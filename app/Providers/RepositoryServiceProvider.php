<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Interfaces\TaskRepositoryInterface;
use App\Repositories\TaskRepository;

use App\Interfaces\ProjectRepositoryInterface;
use App\Repositories\ProjectRepository;

use App\Interfaces\AuthRepositoryInterface;
use App\Repositories\AuthRepository;

use App\Interfaces\ProjectServiceInterface;
use App\Services\ProjectService;

use App\Interfaces\TeamMemberRepositoryInterface;
use App\Repositories\TeamMemberRepository;

use App\Interfaces\TeamMemberServiceInterface;
use App\Services\TeamMemberService;

use App\Interfaces\ReportRepositoryInterface;
use App\Repositories\ReportRepository;

use App\Interfaces\ReportServiceInterface;
use App\Services\ReportService;

use App\Interfaces\SettingRepositoryInterface;
use App\Repositories\SettingRepository;

use App\Interfaces\SettingServiceInterface;
use App\Services\SettingService;

use App\Interfaces\AuthServiceInterface;
use App\Interfaces\PermissionRepositoryInterface;
use App\Interfaces\PermissionServiceInterface;
use App\Interfaces\RoleRepositoryInterface;
use App\Interfaces\RoleServiceInterface;
use App\Services\AuthService;

use App\Interfaces\TaskServiceInterface;
use App\Services\TaskService;

use App\Interfaces\UserRepositoryInterface;
use App\Repositories\UserRepository;

use App\Interfaces\UserServiceInterface;
use App\Repositories\PermissionRepository;
use App\Repositories\RoleRepository;
use App\Services\PermissionService;
use App\Services\RoleService;
use App\Services\UserService;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            TaskRepositoryInterface::class,
            TaskRepository::class
        );

        $this->app->bind(
            ProjectRepositoryInterface::class,
            ProjectRepository::class
        );

        $this->app->bind(
            AuthRepositoryInterface::class,
            AuthRepository::class
        );

        $this->app->bind(
            ProjectRepositoryInterface::class,
            ProjectRepository::class
        );

        $this->app->bind(
            ProjectServiceInterface::class,
            ProjectService::class
        );

        $this->app->bind(
            TeamMemberRepositoryInterface::class,
            TeamMemberRepository::class
        );

        $this->app->bind(
            TeamMemberServiceInterface::class,
            TeamMemberService::class
        );

        $this->app->bind(
            ReportRepositoryInterface::class,
            ReportRepository::class
        );

        $this->app->bind(
            ReportServiceInterface::class,
            ReportService::class
        );

        $this->app->bind(
            SettingRepositoryInterface::class,
            SettingRepository::class
        );

        $this->app->bind(
            SettingServiceInterface::class,
            SettingService::class
        );

        $this->app->bind(
            AuthServiceInterface::class,
            AuthService::class
        );

        $this->app->bind(
            TaskServiceInterface::class,
            TaskService::class
        );

        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        $this->app->bind(
            UserServiceInterface::class,
            UserService::class
        );

        $this->app->bind(
            RoleRepositoryInterface::class,
            RoleRepository::class
        );

        $this->app->bind(
            RoleServiceInterface::class,
            RoleService::class
        );

        $this->app->bind(
            PermissionRepositoryInterface::class,
            PermissionRepository::class
        );

        $this->app->bind(
            PermissionServiceInterface::class,
            PermissionService::class
        );
    }
}