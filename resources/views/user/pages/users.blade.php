@extends('user.layouts.app')

@section('title', 'Investors')

@section('content')
    <h1 class="h2 mb-3">Investors</h1>
    <!-- DYNAMIC: totals -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="card lift h-100">
                <div class="card-body">
                    <div class="text-secondary">Total investors</div>
                    <strong class="num fs-4">6</strong>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card lift h-100">
                <div class="card-body">
                    <div class="text-secondary">Active</div>
                    <strong class="num fs-4">5</strong>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card lift h-100">
                <div class="card-body">
                    <div class="text-secondary">Pending KYC</div>
                    <strong class="num fs-4">2</strong>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card lift h-100">
                <div class="card-body">
                    <div class="text-secondary">Suspended</div>
                    <strong class="num fs-4">1</strong>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <table id="tx" class="table table-hover align-middle nowrap w-100">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Investor</th>
                        <th>KYC</th>
                        <th>Balance</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DYNAMIC: Loop starts here -->
                    <tr>
                        <td>U-201</td>
                        <td>
                            <span class="avatar me-2" data-i="AR"></span>Amina Rahman
                        </td>
                        <td>
                            <span class="st st-success">Verified</span>
                        </td>
                        <td class="num">$6,300</td>
                        <td>2026-05-14</td>
                        <td>
                            <span class="st st-success">Active</span>
                        </td>
                        <td>
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="edit"
                                aria-label="Edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="suspend" aria-label="Suspend"
                                title="Suspend">
                                <i class="bi bi-slash-circle"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>U-202</td>
                        <td>
                            <span class="avatar me-2" data-i="DO"></span>Daniel Okafor
                        </td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td class="num">$9,450</td>
                        <td>2026-06-14</td>
                        <td>
                            <span class="st st-success">Active</span>
                        </td>
                        <td>
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="edit"
                                aria-label="Edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="suspend" aria-label="Suspend"
                                title="Suspend">
                                <i class="bi bi-slash-circle"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>U-203</td>
                        <td>
                            <span class="avatar me-2" data-i="LH"></span>Lina Haddad
                        </td>
                        <td>
                            <span class="st st-success">Verified</span>
                        </td>
                        <td class="num">$12,600</td>
                        <td>2026-07-14</td>
                        <td>
                            <span class="st st-success">Active</span>
                        </td>
                        <td>
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="edit"
                                aria-label="Edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="suspend" aria-label="Suspend"
                                title="Suspend">
                                <i class="bi bi-slash-circle"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>U-204</td>
                        <td>
                            <span class="avatar me-2" data-i="MS"></span>Marco Silva
                        </td>
                        <td>
                            <span class="st st-danger">Rejected</span>
                        </td>
                        <td class="num">$15,750</td>
                        <td>2026-08-14</td>
                        <td>
                            <span class="st st-danger">Suspended</span>
                        </td>
                        <td>
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="edit"
                                aria-label="Edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="suspend" aria-label="Suspend"
                                title="Suspend">
                                <i class="bi bi-slash-circle"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>U-205</td>
                        <td>
                            <span class="avatar me-2" data-i="PN"></span>Priya Nair
                        </td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td class="num">$18,900</td>
                        <td>2026-09-14</td>
                        <td>
                            <span class="st st-success">Active</span>
                        </td>
                        <td>
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="edit"
                                aria-label="Edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="suspend" aria-label="Suspend"
                                title="Suspend">
                                <i class="bi bi-slash-circle"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>U-206</td>
                        <td>
                            <span class="avatar me-2" data-i="CW"></span>Chen Wei
                        </td>
                        <td>
                            <span class="st st-success">Verified</span>
                        </td>
                        <td class="num">$22,050</td>
                        <td>2026-10-14</td>
                        <td>
                            <span class="st st-success">Active</span>
                        </td>
                        <td>
                            <button class="btn btn-soft btn-icon" data-action="view"
                                aria-label="View" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-soft btn-icon" data-action="edit"
                                aria-label="Edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-icon"
                                data-action="suspend" aria-label="Suspend"
                                title="Suspend">
                                <i class="bi bi-slash-circle"></i>
                            </button>
                        </td>
                    </tr>
                    <!-- DYNAMIC: Loop ends here -->
                </tbody>
            </table>
        </div>
    </div>

@endsection
