<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class Testمشاريع extends TestCase
{
    private $mockPdo;
    private $request;
    private $response;
    private $stream;

    protected function setUp(): void
    {
        $this->mockPdo = $this->createMock(\PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
        $this->stream = $this->createMock(StreamInterface::class);
    }

    public function testGetمشاريع()
    {
        $this->mockPdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مشاريع')
            ->willReturn($this->createMock(\PDOStatement::class));

        $مشاريعController = new مشاريعController($this->mockPdo);
        $response = $مشاريعController->getمشاريع($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostمشاريع()
    {
        $data = ['name' => 'Test Project', 'description' => 'Test project description'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مشاريع (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $مشاريعController = new مشاريعController($this->mockPdo);
        $response = $مشاريعController->postمشاريع($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutمشاريع()
    {
        $data = ['name' => 'Updated Test Project', 'description' => 'Updated test project description'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مشاريع SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $مشاريعController = new مشاريعController($this->mockPdo);
        $response = $مشاريعController->putمشاريع($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteمشاريع()
    {
        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مشاريع WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $مشاريعController = new مشاريعController($this->mockPdo);
        $response = $مشاريعController->deleteمشاريع($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}