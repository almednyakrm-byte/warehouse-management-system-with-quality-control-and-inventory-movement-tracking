<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use QualityControlModule;

class TestQualityControl extends TestCase
{
    private $qualityControlModule;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->qualityControlModule = new QualityControlModule($this->pdo);
    }

    public function testGetAllQualityControls()
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([]));

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Quality Control 1'],
                ['id' => 2, 'name' => 'Quality Control 2']
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM quality_control'))
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $result = $this->qualityControlModule->getAllQualityControls($request, $response);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testGetQualityControlById()
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([1]));

        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Quality Control 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM quality_control WHERE id = ?'))
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with($this->equalTo('id'))
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->qualityControlModule->getQualityControlById($request, $response);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testCreateQualityControl()
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['name' => 'New Quality Control']));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('INSERT INTO quality_control (name) VALUES (?)'))
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'New Quality Control']);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->qualityControlModule->createQualityControl($request, $response);
        $this->assertEquals(201, $result->getStatusCode());
    }

    public function testUpdateQualityControl()
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['name' => 'Updated Quality Control', 'id' => 1]));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('UPDATE quality_control SET name = ? WHERE id = ?'))
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with($this->equalTo('id'))
            ->willReturn(1);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'Updated Quality Control']);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->qualityControlModule->updateQualityControl($request, $response);
        $this->assertEquals(200, $result->getStatusCode());
    }

    public function testDeleteQualityControl()
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([1]));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('DELETE FROM quality_control WHERE id = ?'))
            ->willReturn($stmt);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with($this->equalTo('id'))
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $result = $this->qualityControlModule->deleteQualityControl($request, $response);
        $this->assertEquals(204, $result->getStatusCode());
    }
}