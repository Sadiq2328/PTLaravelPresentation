@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Welcome back, here's a quick overview of your progress.</p>
    </div>
    <div>
        <a href="{{ route('tasks.index') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> New Task
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Total Tasks -->
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted fw-medium mb-1 fs-6">Total Tasks</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ $stats['total'] }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-layers-fill fs-4"></i>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1"><i class="bi bi-arrow-up-short"></i>12%</span>
                    <span class="text-muted small ms-1">from last week</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Done Tasks -->
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted fw-medium mb-1 fs-6">Completed</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ $stats['done'] }}</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1"><i class="bi bi-arrow-up-short"></i>5%</span>
                    <span class="text-muted small ms-1">from last week</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- In Progress -->
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted fw-medium mb-1 fs-6">In Progress</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ $stats['progress'] }}</h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-muted small">Tasks actively being worked on</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- To Do -->
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted fw-medium mb-1 fs-6">To Do</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ $stats['todo'] }}</h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="bi bi-list-task fs-4"></i>
                    </div>
                </div>
                <div class="mt-auto">
                    <span class="text-muted small">Tasks waiting to be started</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card bg-white h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Overall Productivity</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-medium text-dark">Completion Rate</span>
                    <span class="fw-bold text-success">{{ $stats['percentage'] }}%</span>
                </div>
                <div class="progress" style="height: 12px; border-radius: 6px;">
                    <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $stats['percentage'] }}%; border-radius: 6px;" aria-valuenow="{{ $stats['percentage'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                
                <div class="mt-4 pt-3 border-top">
                    <h6 class="fw-semibold mb-3">Recent Activity Highlights</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                            <i class="bi bi-plus"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-medium">New project planned</p>
                            <small class="text-muted">Today at 10:24 AM</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                            <i class="bi bi-check2"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-medium">Frontend layout updated</p>
                            <small class="text-muted">Yesterday at 4:30 PM</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card bg-primary text-white h-100 premium-card position-relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 200px; height: 200px; top: -50px; right: -50px;"></div>
            
            <div class="card-body p-4 position-relative z-1 d-flex flex-column h-100">
                <h5 class="fw-bold mb-4">Go Premium <i class="bi bi-star-fill text-warning ms-1"></i></h5>
                <p class="mb-4 text-white-50">Unlock advanced analytics, unlimited team members, and custom integrations.</p>
                <div class="mt-auto">
                    <a href="#" class="btn btn-light rounded-pill px-4 fw-medium text-primary">Upgrade Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
