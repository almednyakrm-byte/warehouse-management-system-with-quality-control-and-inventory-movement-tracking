<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class TestProducts extends TestCase
{
    private $pdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetProducts()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM products')
            ->willReturn($this->createMock(PDOStatement::class));

        $products = new Products($this->pdo);
        $result = $products->getProducts($this->request, $this->response);

        $this->assertIsArray($result);
    }

    public function testGetProductById()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM products WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $products = new Products($this->pdo);
        $result = $products->getProductById($id, $this->request, $this->response);

        $this->assertIsArray($result);
    }

    public function testCreateProduct()
    {
        $data = [
            'name' => 'Test Product',
            'price' => 10.99,
            'description' => 'This is a test product',
        ];

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO products (name, price, description) VALUES (:name, :price, :description)')
            ->willReturn($this->createMock(PDOStatement::class));

        $products = new Products($this->pdo);
        $result = $products->createProduct($this->request, $this->response);

        $this->assertIsArray($result);
    }

    public function testUpdateProduct()
    {
        $id = 1;
        $data = [
            'name' => 'Updated Product',
            'price' => 12.99,
            'description' => 'This is an updated product',
        ];

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE products SET name = :name, price = :price, description = :description WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $products = new Products($this->pdo);
        $result = $products->updateProduct($id, $this->request, $this->response);

        $this->assertIsArray($result);
    }

    public function testDeleteProduct()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM products WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));

        $products = new Products($this->pdo);
        $result = $products->deleteProduct($id, $this->request, $this->response);

        $this->assertIsArray($result);
    }
}