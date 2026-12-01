@php
    $total_salary = 0;
    $total_deduction = 0;
    $salary = 0;
    $deduction = 0;
    $allowance = 0;
@endphp

<div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="Salary">
    <div class="card">
        <div class="card-header">
            <button onclick="SalaryRefresh()"
                class="btn btn-sm btn-outline-success mr-2 ml-2 intro-y">Refresh</button>
            @isset($emp)
                <button onclick="addSalary()" class="btn btn-sm btn-outline-info float-end intro-y"
                    data-bs-toggle="modal" data-bs-target="#new-salary-modal">Add New</button>
            @endisset

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="salary-history-table"
                    class="table table-bordered table-striped table-hover">
                    <!-- <colgroup>
                        <col style="width: 10%;">  
                        <col style="width: 10%;">  
                        <col style="width: 18%;">  
                        <col style="width: 12%;">  
                        <col style="width: 12%;">  
                        <col style="width: 10%;">  
                        <col style="width: 14%;">  
                        <col style="width: 14%;">  
                    </colgroup> -->
                    <thead>
                        <tr>
                            <th>Entry Type</th>
                            <th>Salary</th>
                            <th>Companies</th>
                            <th>Changed</th>
                            <th>After</th>
                            <th>Status</th>
                            <th>Effective From</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- JS will populate -->
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</div>

 <!-- <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="Salary">
    <div class="card">
        <div class="card-header">
            <button onclick="SalaryRefresh()"
                class="btn btn-sm btn-outline-success mr-2 ml-2 intro-y">Refresh</button>
            @isset($emp)
                <button onclick="addSalary()" class="btn btn-sm btn-outline-info float-end intro-y"
                    data-bs-toggle="modal" data-bs-target="#new-salary-modal">Add New</button>
            @endisset

        </div>
        <div class="card-body">
            <div class="table-responsive">
            <table id="salary-history-table"
                class="table border table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Entry Type</th>
                        <th>Salary</th>
                        <th>Companies</th>
                        <th>Changed</th>
                        <th>After</th>
                        <th>Status</th>
                        <th>Effective From</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div> -->

