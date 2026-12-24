@extends('layouts.app')

@section('content')
    <div class="container">
        <button id="spa-logout" class="btn btn-danger">
            Logout
        </button>
        <h1>User Dashboard</h1>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card p-3">
                    <h5>Total Projects</h5>
                    <h2 id="total-projects">0</h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3">
                    <h5>Pending</h5>
                    <h2 id="pending-projects">0</h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3">
                    <h5>In Progress</h5>
                    <h2 id="in-progress-projects">0</h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3">
                    <h5>Completed</h5>
                    <h2 id="completed-projects">0</h2>
                </div>
            </div>
        </div>

        <div class="card p-3">
            <h4>My Assigned Projects</h4>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                        </tr>
                    </thead>
                    <tbody id="projects-list">
                        <tr>
                            <td colspan="4">Loading projects...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/user/userDashboard.js')
@endpush