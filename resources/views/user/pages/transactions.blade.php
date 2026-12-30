@extends('user.layouts.app')

@section('title', 'Transactions')

@section('content')
    <h1 class="h2 mb-3">Transactions</h1>
    <!-- DYNAMIC: totals -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="card lift h-100">
                <div class="card-body">
                    <div class="text-secondary">Deposits</div>
                    <strong class="num fs-4">$7,500</strong>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card lift h-100">
                <div class="card-body">
                    <div class="text-secondary">Withdrawals</div>
                    <strong class="num fs-4">$6,000</strong>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card lift h-100">
                <div class="card-body">
                    <div class="text-secondary">Profit</div>
                    <strong class="num fs-4">$4,500</strong>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card lift h-100">
                <div class="card-body">
                    <div class="text-secondary">Investments</div>
                    <strong class="num fs-4">$6,750</strong>
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <form id="filters" class="v-form row g-3 align-items-end">
                <div class="col-6 col-lg">
                    <label class="form-label" for="from">From</label>
                    <input type="date" class="form-control" id="from" name="from">
                </div>
                <div class="col-6 col-lg">
                    <label class="form-label" for="to">To</label>
                    <input type="date" class="form-control" id="to" name="to">
                </div>
                <div class="col-6 col-lg">
                    <label class="form-label" for="type">Type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">All</option>
                        <option>Deposit</option>
                        <option>Withdraw</option>
                        <option>Profit</option>
                        <option>Investment</option>
                    </select>
                </div>
                <div class="col-6 col-lg">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All</option>
                        <option>Completed</option>
                        <option>Pending</option>
                        <option>Rejected</option>
                        <option>Active</option>
                    </select>
                </div>
                <div class="col-12 col-lg-auto">
                    <button type="reset" class="btn btn-soft w-100">Clear filters
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <table id="tx" class="table table-hover align-middle nowrap w-100">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Investor</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DYNAMIC: Loop starts here -->
                    <tr>
                        <td>TX-5001</td>
                        <td>
                            <span class="avatar me-2" data-i="AR"></span>Amina Rahman
                        </td>
                        <td>Deposit</td>
                        <td class="num">$750</td>
                        <td>2026-12-01</td>
                        <td>
                            <span class="st st-info">Completed</span>
                        </td>
                        <td>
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
                        <td>TX-5002</td>
                        <td>
                            <span class="avatar me-2" data-i="DO"></span>Daniel Okafor
                        </td>
                        <td>Withdraw</td>
                        <td class="num">$1,500</td>
                        <td>2026-12-02</td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td>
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
                        <td>TX-5003</td>
                        <td>
                            <span class="avatar me-2" data-i="LH"></span>Lina Haddad
                        </td>
                        <td>Profit</td>
                        <td class="num">$2,250</td>
                        <td>2026-12-03</td>
                        <td>
                            <span class="st st-danger">Rejected</span>
                        </td>
                        <td>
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
                        <td>TX-5004</td>
                        <td>
                            <span class="avatar me-2" data-i="MS"></span>Marco Silva
                        </td>
                        <td>Investment</td>
                        <td class="num">$3,000</td>
                        <td>2026-12-04</td>
                        <td>
                            <span class="st st-info">Completed</span>
                        </td>
                        <td>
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
                        <td>TX-5005</td>
                        <td>
                            <span class="avatar me-2" data-i="PN"></span>Priya Nair
                        </td>
                        <td>Deposit</td>
                        <td class="num">$3,750</td>
                        <td>2026-12-05</td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td>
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
                        <td>TX-5006</td>
                        <td>
                            <span class="avatar me-2" data-i="CW"></span>Chen Wei
                        </td>
                        <td>Withdraw</td>
                        <td class="num">$750</td>
                        <td>2026-12-06</td>
                        <td>
                            <span class="st st-danger">Rejected</span>
                        </td>
                        <td>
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
                        <td>TX-5007</td>
                        <td>
                            <span class="avatar me-2" data-i="AR"></span>Amina Rahman
                        </td>
                        <td>Profit</td>
                        <td class="num">$1,500</td>
                        <td>2026-12-07</td>
                        <td>
                            <span class="st st-info">Completed</span>
                        </td>
                        <td>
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
                        <td>TX-5008</td>
                        <td>
                            <span class="avatar me-2" data-i="DO"></span>Daniel Okafor
                        </td>
                        <td>Investment</td>
                        <td class="num">$2,250</td>
                        <td>2026-12-08</td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td>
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
                        <td>TX-5009</td>
                        <td>
                            <span class="avatar me-2" data-i="LH"></span>Lina Haddad
                        </td>
                        <td>Deposit</td>
                        <td class="num">$3,000</td>
                        <td>2026-12-09</td>
                        <td>
                            <span class="st st-danger">Rejected</span>
                        </td>
                        <td>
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
                        <td>TX-5010</td>
                        <td>
                            <span class="avatar me-2" data-i="MS"></span>Marco Silva
                        </td>
                        <td>Withdraw</td>
                        <td class="num">$3,750</td>
                        <td>2026-12-10</td>
                        <td>
                            <span class="st st-info">Completed</span>
                        </td>
                        <td>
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
                        <td>TX-5011</td>
                        <td>
                            <span class="avatar me-2" data-i="PN"></span>Priya Nair
                        </td>
                        <td>Profit</td>
                        <td class="num">$750</td>
                        <td>2026-12-11</td>
                        <td>
                            <span class="st st-warning">Pending</span>
                        </td>
                        <td>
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
                        <td>TX-5012</td>
                        <td>
                            <span class="avatar me-2" data-i="CW"></span>Chen Wei
                        </td>
                        <td>Investment</td>
                        <td class="num">$1,500</td>
                        <td>2026-12-12</td>
                        <td>
                            <span class="st st-danger">Rejected</span>
                        </td>
                        <td>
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

@endsection
