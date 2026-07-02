<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\FinanceController;
use App\Repository\FinanceRepository;
use App\Entity\Finance;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestFinance extends TestCase
{
    private $financeController;
    private $financeRepository;
    private $mockPDO;

    protected function setUp(): void
    {
        $this->financeRepository = $this->createMock(FinanceRepository::class);
        $this->mockPDO = $this->createMock(\PDO::class);
        $this->financeController = new FinanceController($this->financeRepository);
    }

    public function testGetFinance(): void
    {
        $finance = new Finance();
        $finance->setId(1);
        $finance->setName('Test Finance');
        $finance->setAmount(100);

        $this->financeRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($finance);

        $response = $this->financeController->getFinance(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($finance, $response->getContent());
    }

    public function testGetFinanceNotFound(): void
    {
        $this->financeRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->financeController->getFinance(1);
    }

    public function testGetFinances(): void
    {
        $finances = [
            new Finance(),
            new Finance(),
            new Finance(),
        ];

        $this->financeRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($finances);

        $response = $this->financeController->getFinances();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($finances, $response->getContent());
    }

    public function testPostFinance(): void
    {
        $finance = new Finance();
        $finance->setName('Test Finance');
        $finance->setAmount(100);

        $this->financeRepository->expects($this->once())
            ->method('save')
            ->with($finance)
            ->willReturn($finance);

        $request = new Request();
        $request->request->set('name', 'Test Finance');
        $request->request->set('amount', 100);

        $response = $this->financeController->postFinance($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($finance, $response->getContent());
    }

    public function testPutFinance(): void
    {
        $finance = new Finance();
        $finance->setId(1);
        $finance->setName('Test Finance');
        $finance->setAmount(100);

        $this->financeRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($finance);

        $this->financeRepository->expects($this->once())
            ->method('save')
            ->with($finance)
            ->willReturn($finance);

        $request = new Request();
        $request->request->set('name', 'Test Finance');
        $request->request->set('amount', 100);

        $response = $this->financeController->putFinance(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($finance, $response->getContent());
    }

    public function testPutFinanceNotFound(): void
    {
        $this->financeRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->financeController->putFinance(1, new Request());
    }

    public function testDeleteFinance(): void
    {
        $finance = new Finance();
        $finance->setId(1);

        $this->financeRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($finance);

        $this->financeRepository->expects($this->once())
            ->method('remove')
            ->with($finance);

        $response = $this->financeController->deleteFinance(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteFinanceNotFound(): void
    {
        $this->financeRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->financeController->deleteFinance(1);
    }
}