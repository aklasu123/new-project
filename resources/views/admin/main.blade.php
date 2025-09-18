<div class="container-fluid p-4">
            <h2 class="mb-4">Dashboard Overview</h2>
            
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card dashboard-card border-left-primary">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Users
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{$user}}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users card-icon text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card dashboard-card border-left-success">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Number of Post
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{$post}}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-dollar-sign card-icon text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card dashboard-card border-left-info">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Number of Admin
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{$userType}}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clipboard-list card-icon text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                
            
            <!-- Charts Row -->
            <div class="row mb-4">
                <div class="col-xl-8">
                    <div class="chart-container">
                        
                        <canvas id="revenueChart" height="300"></canvas>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="chart-container">
                        <h5 class="mb-3"></h5>
                        <canvas id="trafficChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders -->
           
        </div>