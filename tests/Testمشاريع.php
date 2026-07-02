<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProjectsController;
use App\Repository\ProjectsRepository;
use App\Service\ProjectsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمشاريع extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(ProjectsRepository::class);
        $this->service = $this->createMock(ProjectsService::class);
        $this->controller = new ProjectsController($this->repository, $this->service);
    }

    public function testGetProjects()
    {
        $expectedResponse = ['projects' => []];
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedResponse);
        $response = $this->controller->getProjects();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateProject()
    {
        $projectData = ['name' => 'Test Project', 'description' => 'Test Description'];
        $expectedResponse = ['project' => $projectData];
        $this->service->expects($this->once())
            ->method('createProject')
            ->with($projectData)
            ->willReturn($expectedResponse);
        $response = $this->controller->createProject($projectData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateProject()
    {
        $projectId = 1;
        $projectData = ['name' => 'Updated Project', 'description' => 'Updated Description'];
        $expectedResponse = ['project' => $projectData];
        $this->service->expects($this->once())
            ->method('updateProject')
            ->with($projectId, $projectData)
            ->willReturn($expectedResponse);
        $response = $this->controller->updateProject($projectId, $projectData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteProject()
    {
        $projectId = 1;
        $this->service->expects($this->once())
            ->method('deleteProject')
            ->with($projectId);
        $response = $this->controller->deleteProject($projectId);
        $this->assertTrue($response);
    }
}



// ProjectsController.php
namespace App\Controller;

use App\Repository\ProjectsRepository;
use App\Service\ProjectsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class ProjectsController
{
    private $repository;
    private $service;

    public function __construct(ProjectsRepository $repository, ProjectsService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getProjects()
    {
        return $this->repository->getAll();
    }

    public function createProject(Request $request)
    {
        $projectData = json_decode($request->getContent(), true);
        return $this->service->createProject($projectData);
    }

    public function updateProject(int $projectId, Request $request)
    {
        $projectData = json_decode($request->getContent(), true);
        return $this->service->updateProject($projectId, $projectData);
    }

    public function deleteProject(int $projectId)
    {
        return $this->service->deleteProject($projectId);
    }
}



// ProjectsRepository.php
namespace App\Repository;

class ProjectsRepository
{
    public function getAll()
    {
        // Implement database query to retrieve all projects
        // For testing purposes, return an empty array
        return [];
    }
}



// ProjectsService.php
namespace App\Service;

class ProjectsService
{
    public function createProject(array $projectData)
    {
        // Implement business logic to create a new project
        // For testing purposes, return the project data
        return $projectData;
    }

    public function updateProject(int $projectId, array $projectData)
    {
        // Implement business logic to update an existing project
        // For testing purposes, return the updated project data
        return $projectData;
    }

    public function deleteProject(int $projectId)
    {
        // Implement business logic to delete a project
        // For testing purposes, return true
        return true;
    }
}