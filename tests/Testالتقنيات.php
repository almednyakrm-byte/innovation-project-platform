<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\TechnologiesController;
use App\Repository\TechnologiesRepository;
use App\Entity\Technologies;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testالتقنيات extends TestCase
{
    private $technologiesController;
    private $technologiesRepository;
    private $router;
    private $pdo;

    protected function setUp(): void
    {
        $this->technologiesRepository = $this->createMock(TechnologiesRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->technologiesController = new TechnologiesController($this->technologiesRepository, $this->router, $this->pdo);
    }

    public function testGetTechnologies()
    {
        $technologies = [
            new Technologies('1', 'Technology 1'),
            new Technologies('2', 'Technology 2'),
        ];

        $this->technologiesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($technologies);

        $response = $this->technologiesController->getTechnologies();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($technologies), $response->getContent());
    }

    public function testPostTechnologies()
    {
        $technologies = new Technologies('1', 'Technology 1');
        $request = new Request([], [], ['technologies' => $technologies]);

        $this->technologiesRepository->expects($this->once())
            ->method('save')
            ->with($technologies);

        $response = $this->technologiesController->postTechnologies($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutTechnologies()
    {
        $technologies = new Technologies('1', 'Technology 1');
        $request = new Request([], [], ['technologies' => $technologies]);

        $this->technologiesRepository->expects($this->once())
            ->method('update')
            ->with($technologies);

        $response = $this->technologiesController->putTechnologies($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteTechnologies()
    {
        $technologies = new Technologies('1', 'Technology 1');
        $request = new Request([], [], ['id' => $technologies->getId()]);

        $this->technologiesRepository->expects($this->once())
            ->method('delete')
            ->with($technologies);

        $response = $this->technologiesController->deleteTechnologies($request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// TechnologiesController.php

namespace App\Controller;

use App\Repository\TechnologiesRepository;
use App\Entity\Technologies;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use PDO;

class TechnologiesController
{
    private $technologiesRepository;
    private $router;
    private $pdo;

    public function __construct(TechnologiesRepository $technologiesRepository, RouterInterface $router, PDO $pdo)
    {
        $this->technologiesRepository = $technologiesRepository;
        $this->router = $router;
        $this->pdo = $pdo;
    }

    public function getTechnologies()
    {
        $technologies = $this->technologiesRepository->findAll();
        return new Response(json_encode($technologies));
    }

    public function postTechnologies(Request $request)
    {
        $technologies = $request->request->get('technologies');
        $this->technologiesRepository->save($technologies);
        return new Response('', Response::HTTP_CREATED);
    }

    public function putTechnologies(Request $request)
    {
        $technologies = $request->request->get('technologies');
        $this->technologiesRepository->update($technologies);
        return new Response('', Response::HTTP_OK);
    }

    public function deleteTechnologies(Request $request)
    {
        $id = $request->request->get('id');
        $technologies = $this->technologiesRepository->findOneById($id);
        $this->technologiesRepository->delete($technologies);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}