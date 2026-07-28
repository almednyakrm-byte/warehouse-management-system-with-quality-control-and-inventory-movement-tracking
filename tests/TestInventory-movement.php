<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\InventoryMovement;

class TestInventoryMovement extends TestCase
{
    private $inventoryMovement;
    private $mockPdo;

    protected function setUp(): void
    {
        $this->mockPdo = $this->createMock(\PDO::class);
        $this->inventoryMovement = new InventoryMovement($this->mockPdo);
    }

    public function testGetInventoryMovement()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $this->mockPdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM inventory_movement')
            ->willReturn($this->createMock(\PDOStatement::class));

        $result = $this->inventoryMovement->getInventoryMovement($request, $response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testPostInventoryMovement()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn([
                'product_id' => 1,
                'quantity' => 10,
                'movement_type' => 'in',
            ]);

        $response = $this->createMock(ResponseInterface::class);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO inventory_movement (product_id, quantity, movement_type) VALUES (:product_id, :quantity, :movement_type)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $result = $this->inventoryMovement->postInventoryMovement($request, $response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testPutInventoryMovement()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn([
                'id' => 1,
                'product_id' => 1,
                'quantity' => 10,
                'movement_type' => 'in',
            ]);

        $response = $this->createMock(ResponseInterface::class);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE inventory_movement SET product_id = :product_id, quantity = :quantity, movement_type = :movement_type WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $result = $this->inventoryMovement->putInventoryMovement($request, $response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testDeleteInventoryMovement()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $this->mockPdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM inventory_movement WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $result = $this->inventoryMovement->deleteInventoryMovement($request, $response);

        $this->assertInstanceOf(ResponseInterface::class, $result);
    }
}