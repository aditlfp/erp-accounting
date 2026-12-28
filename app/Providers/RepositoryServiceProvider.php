<?php

namespace App\Providers;

use App\Interfaces\Repositories\BranchRepositoryInterface;
use App\Interfaces\Repositories\ChartAccountRepositoryInterface;
use App\Interfaces\Repositories\CustomerRepositoryInterface;
use App\Interfaces\Repositories\ActivityLogRepositoryInterface;
use App\Interfaces\Repositories\HeadOfficeRepositoryInterface;
use App\Interfaces\Repositories\JournalDetailRepositoryInterface;
use App\Interfaces\Repositories\JournalRepositoryInterface;
use App\Interfaces\Repositories\PayablePaymentRepositoryInterface;
use App\Interfaces\Repositories\PurchaseInvoiceRepositoryInterface;
use App\Interfaces\Repositories\ReceivablePaymentRepositoryInterface;
use App\Interfaces\Repositories\RegionRepositoryInterface;
use App\Interfaces\Repositories\SalesInvoiceRepositoryInterface;
use App\Interfaces\Repositories\SupplierRepositoryInterface;
use App\Interfaces\Repositories\TypeAccountRepositoryInterface;
use App\Interfaces\Repositories\UserLoginSessionRepositoryInterface;
use App\Interfaces\Repositories\UserRepositoryInterface;
use App\Interfaces\Services\LoginSessionServiceInterface;
use App\Interfaces\Services\UserRegistrationServiceInterface;
use App\Repositories\BranchRepository;
use App\Repositories\ChartAccountRepository;
use App\Repositories\CustomerRepository;
use App\Repositories\ActivityLogRepository;
use App\Repositories\HeadOfficeRepository;
use App\Repositories\JournalDetailRepository;
use App\Repositories\JournalRepository;
use App\Repositories\PayablePaymentRepository;
use App\Repositories\PurchaseInvoiceRepository;
use App\Repositories\ReceivablePaymentRepository;
use App\Repositories\RegionRepository;
use App\Repositories\SalesInvoiceRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\TypeAccountRepository;
use App\Repositories\UserLoginSessionRepository;
use App\Repositories\UserRepository;
use App\Services\LoginSessionService;
use App\Services\UserRegistrationService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ActivityLogRepositoryInterface::class, ActivityLogRepository::class);
        $this->app->bind(TypeAccountRepositoryInterface::class, TypeAccountRepository::class);
        $this->app->bind(ChartAccountRepositoryInterface::class, ChartAccountRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(SupplierRepositoryInterface::class, SupplierRepository::class);
        $this->app->bind(HeadOfficeRepositoryInterface::class, HeadOfficeRepository::class);
        $this->app->bind(RegionRepositoryInterface::class, RegionRepository::class);
        $this->app->bind(BranchRepositoryInterface::class, BranchRepository::class);
        $this->app->bind(JournalRepositoryInterface::class, JournalRepository::class);
        $this->app->bind(JournalDetailRepositoryInterface::class, JournalDetailRepository::class);
        $this->app->bind(SalesInvoiceRepositoryInterface::class, SalesInvoiceRepository::class);
        $this->app->bind(ReceivablePaymentRepositoryInterface::class, ReceivablePaymentRepository::class);
        $this->app->bind(PurchaseInvoiceRepositoryInterface::class, PurchaseInvoiceRepository::class);
        $this->app->bind(PayablePaymentRepositoryInterface::class, PayablePaymentRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserLoginSessionRepositoryInterface::class, UserLoginSessionRepository::class);
        $this->app->bind(LoginSessionServiceInterface::class, LoginSessionService::class);
        $this->app->bind(UserRegistrationServiceInterface::class, UserRegistrationService::class);
    }
}
