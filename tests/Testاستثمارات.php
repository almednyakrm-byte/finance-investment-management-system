<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\HttpKernel\Controller\ControllerResolver;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernel;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use App\Controller\EstithmatsController;
use App\Repository\EstithmatsRepository;
use App\Entity\Estithmat;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\ORM\Tools\Setup;
use Doctrine\ORM\EntityManager;
use PDO;

class TestEstithmats extends TestCase
{
    private $kernel;
    private $controllerResolver;
    private $tokenStorage;
    private $estithmatsController;
    private $estithmatsRepository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->kernel = new Kernel('test', true);
        $this->kernel->boot();

        $this->controllerResolver = new ControllerResolver();
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);

        $this->estithmatsController = new EstithmatsController(
            $this->kernel->getContainer()->get('doctrine')->getManager(),
            $this->kernel->getContainer()->get('security.token_storage')
        );

        $this->estithmatsRepository = $this->createMock(EstithmatsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
    }

    public function testGetEstithmats()
    {
        $this->estithmatsRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                new Estithmat(),
                new Estithmat(),
            ]);

        $request = new Request();
        $request->attributes->set('_route', 'estithmats_get');

        $response = $this->controllerResolver->getController($request);
        $response = $response->handle($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostEstithmats()
    {
        $estithmat = new Estithmat();
        $estithmat->setName('Test Estithmat');

        $this->estithmatsRepository->expects($this->once())
            ->method('save')
            ->with($estithmat)
            ->willReturn($estithmat);

        $request = new Request();
        $request->request->set('name', 'Test Estithmat');
        $request->attributes->set('_route', 'estithmats_post');

        $response = $this->controllerResolver->getController($request);
        $response = $response->handle($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutEstithmats()
    {
        $estithmat = new Estithmat();
        $estithmat->setId(1);
        $estithmat->setName('Test Estithmat');

        $this->estithmatsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($estithmat);

        $this->estithmatsRepository->expects($this->once())
            ->method('save')
            ->with($estithmat)
            ->willReturn($estithmat);

        $request = new Request();
        $request->request->set('name', 'Test Estithmat');
        $request->attributes->set('_route', 'estithmats_put');
        $request->attributes->set('id', 1);

        $response = $this->controllerResolver->getController($request);
        $response = $response->handle($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteEstithmats()
    {
        $estithmat = new Estithmat();
        $estithmat->setId(1);

        $this->estithmatsRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($estithmat);

        $this->estithmatsRepository->expects($this->once())
            ->method('remove')
            ->with($estithmat)
            ->willReturn($estithmat);

        $request = new Request();
        $request->attributes->set('_route', 'estithmats_delete');
        $request->attributes->set('id', 1);

        $response = $this->controllerResolver->getController($request);
        $response = $response->handle($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}