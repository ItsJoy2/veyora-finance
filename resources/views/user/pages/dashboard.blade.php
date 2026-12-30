@extends('user.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h2 mb-3">Dashboard overview</h1>
    <!-- DYNAMIC: KPI values -->
    <div class="row g-3">
        <div class="col-sm-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <i class="bi bi-briefcase"></i>
                        <span class="trend">+12.4% ↑</span>
                    </div>
                    <p class="text-secondary mt-3 mb-1">Total portfolio value</p>
                    <strong class="num">$128,450</strong>
                    <svg viewBox="0 0 100 36" preserveAspectRatio="none"
                        aria-hidden="true" stroke="#10b981">
                        <polyline points="0,32 20,26 40,28 60,17 80,13 100,4" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <i class="bi bi-cash-stack"></i>
                        <span class="trend">+16.8% ↑</span>
                    </div>
                    <p class="text-secondary mt-3 mb-1">Total profit / ROI</p>
                    <strong class="num">$18,450</strong>
                    <svg viewBox="0 0 100 36" preserveAspectRatio="none"
                        aria-hidden="true" stroke="#10b981">
                        <polyline points="0,30 20,29 40,20 60,22 80,10 100,6" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <i class="bi bi-layers"></i>
                        <span class="trend">+40.0% ↑</span>
                    </div>
                    <p class="text-secondary mt-3 mb-1">Active investments</p>
                    <strong class="num">7</strong>
                    <svg viewBox="0 0 100 36" preserveAspectRatio="none"
                        aria-hidden="true" stroke="#10b981">
                        <polyline points="0,30 25,30 25,20 60,20 60,8 100,8" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <i class="bi bi-hourglass-split"></i>
                        <span class="trend down">-2.1% ↓</span>
                    </div>
                    <p class="text-secondary mt-3 mb-1">Pending withdrawals</p>
                    <strong class="num">$3,200</strong>
                    <svg viewBox="0 0 100 36" preserveAspectRatio="none"
                        aria-hidden="true" stroke="#fb7185">
                        <polyline points="0,8 20,14 40,10 60,22 80,20 100,29" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="card my-3">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                <h2 class="h4">Investment growth</h2>
                <div class="btn-group btn-group-sm" role="group" aria-label="Timeframe">
                    <button class="btn btn-outline-gold" data-range="7D">7D</button>
                    <button class="btn btn-outline-gold" data-range="1M">1M</button>
                    <button class="btn btn-outline-gold active" data-range="6M">6M
                    </button>
                    <button class="btn btn-outline-gold" data-range="1Y">1Y</button>
                    <button class="btn btn-outline-gold" data-range="ALL">ALL</button>
                </div>
            </div>
            <div class="chart-box">
                <canvas id="growth" role="img"
                    aria-label="Portfolio growth, July to December"></canvas>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h4 mb-3">Investment transactions</h2>
            <table id="tx" class="table table-hover align-middle nowrap w-100">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Investor</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DYNAMIC: Loop starts here (transactions) -->
                    <tr>
                        <td>VG-1001</td>
                        <td>Amina Rahman</td>
                        <td>Starter</td>
                        <td>$2,500</td>
                        <td>2026-12-01</td>
                        <td>
                            <span class="st st-success">Active</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1002</td>
                        <td>Daniel Okafor</td>
                        <td>Gold Growth</td>
                        <td>$5,000</td>
                        <td>2026-12-02</td>
                        <td>
                            <span class="st st-info">Completed</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1003</td>
                        <td>Lina Haddad</td>
                        <td>Platinum Global</td>
                        <td>$7,500</td>
                        <td>2026-12-03</td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1004</td>
                        <td>Marco Silva</td>
                        <td>Starter</td>
                        <td>$10,000</td>
                        <td>2026-12-04</td>
                        <td>
                            <span class="st st-danger">Rejected</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1005</td>
                        <td>Priya Nair</td>
                        <td>Gold Growth</td>
                        <td>$12,500</td>
                        <td>2026-12-05</td>
                        <td>
                            <span class="st st-success">Active</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1006</td>
                        <td>Chen Wei</td>
                        <td>Platinum Global</td>
                        <td>$2,500</td>
                        <td>2026-12-06</td>
                        <td>
                            <span class="st st-info">Completed</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1007</td>
                        <td>Amina Rahman</td>
                        <td>Starter</td>
                        <td>$5,000</td>
                        <td>2026-12-07</td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1008</td>
                        <td>Daniel Okafor</td>
                        <td>Gold Growth</td>
                        <td>$7,500</td>
                        <td>2026-12-08</td>
                        <td>
                            <span class="st st-danger">Rejected</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1009</td>
                        <td>Lina Haddad</td>
                        <td>Platinum Global</td>
                        <td>$10,000</td>
                        <td>2026-12-09</td>
                        <td>
                            <span class="st st-success">Active</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1010</td>
                        <td>Marco Silva</td>
                        <td>Starter</td>
                        <td>$12,500</td>
                        <td>2026-12-10</td>
                        <td>
                            <span class="st st-info">Completed</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1011</td>
                        <td>Priya Nair</td>
                        <td>Gold Growth</td>
                        <td>$2,500</td>
                        <td>2026-12-11</td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>VG-1012</td>
                        <td>Chen Wei</td>
                        <td>Platinum Global</td>
                        <td>$5,000</td>
                        <td>2026-12-12</td>
                        <td>
                            <span class="st st-danger">Rejected</span>
                        </td>
                        <td class="text-nowrap">
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="approve"
                                aria-label="Approve" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="delete" aria-label="Delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <!-- DYNAMIC: Loop ends here -->
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h2 class="h4">UI components</h2>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button class="btn btn-gold" data-action="toast">Show toast</button>
                <button class="btn btn-outline-gold">Outline gold</button>
                <button class="btn btn-soft">Secondary</button>
                <button class="btn btn-danger">Danger</button>
                <button class="btn btn-gold" data-action="load">Submit request</button>
            </div>
            <nav aria-label="Sample pagination">
                <ul class="pagination">
                    <li class="page-item">
                        <a class="page-link" href="#">Previous</a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
            <div class="alert alert-success border-success alert-dismissible fade show">
                Deposit confirmed.
                <button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="alert alert-warning border-warning alert-dismissible fade show">
                Complete KYC to request withdrawals.
                <button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <div class="alert alert-danger border-danger alert-dismissible fade show">
                Payment failed. Check the details and try again.<button
                    class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
            <div class="alert alert-info border-info alert-dismissible fade show">
                Statements are ready to download.
                <button class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>

@endsection
