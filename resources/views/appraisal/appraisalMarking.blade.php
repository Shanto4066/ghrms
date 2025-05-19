@extends('../layout/' . $layout)
@section('subhead')
    <title>Apprisal</title>
@endsection
@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Apprisal</h2>
    </div>
    <div class="box p-5">
        <div class="row">
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <div class="d-flex aligh-center justify-content-center  mb-3">
                            <img id="emp_image" src="{{ asset($kpi_assign->image_path ?? 'default-avatar.png') }}"
                                alt="Employee" class="rounded-circle"
                                style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        <h5 id="emp_name" class="mb-1">{{ $kpi_assign->full_name }}</h5>
                        <p id="emp_code" class="text-muted mb-1">{{ $kpi_assign->emp_code }}</p>
                        <p id="emp_designation" class="text-muted mb-1">{{ $kpi_assign->desig_name }}</p>
                        <p id="emp_department" class="text-muted mb-1">{{ $kpi_assign->depart_name }}</p>
                        <p id="emp_company" class="text-muted">{{ $kpi_assign->company }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Core Competency Appraisal</h4>
                        <div class="alert alert-secondary mb-4">
                            <strong>Appraiser will invite Appraisee to Read and Provide Comments on the End of Year Appraisal Performance on Core Competencies (40%) and Target Set (60%).</strong><br>
                            <span class="fw-bold">Legend:</span> Use the +, - buttons or dropdown to select the score for each competency. Maximum score is shown for each item.
                        </div>
                        <form>
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40px;">Sl#</th>
                                        <th>Core Competency</th>
                                        <th style="width: 80px;">Score</th>
                                        <th style="width: 260px;">Obtained Score</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Section A -->
                                    <tr class="table-secondary"><td colspan="4"><strong>A - JOB KNOWLEDGE [30]</strong></td></tr>
                                    <tr>
                                        <td>1</td>
                                        <td>Job Knowledge</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_a1" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Analysis of Problem & Suggestions for work improvement</td>
                                        <td>10</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="10" name="score_a2" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Follow up of proper Procedure</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_a3" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Accuracy, Precision, Thoroughness & Neatness</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_a4" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>Reliability & Decision Making</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_a5" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Section B -->
                                    <tr class="table-secondary"><td colspan="4"><strong>B - QUALITY OF WORK [20]</strong></td></tr>
                                    <tr>
                                        <td>1</td>
                                        <td>Priority Setting</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_b1" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Amount of work Completed</td>
                                        <td>10</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="10" name="score_b2" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Adherence to Work Schedule</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_b3" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Section C -->
                                    <tr class="table-secondary"><td colspan="4"><strong>C - APPROACH TO WORK [20]</strong></td></tr>
                                    <tr>
                                        <td>1</td>
                                        <td>Initiative & Innovativeness</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_c1" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Planning</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_c2" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Following Instructions</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_c3" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Regular Attendance & Discipline</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_c4" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Section D -->
                                    <tr class="table-secondary"><td colspan="4"><strong>D - INTERPERSONAL SKILLS AND ORGANISATION CULTURE [30]</strong></td></tr>
                                    <tr>
                                        <td>1</td>
                                        <td>Interaction with others (superiors, co-workers & other staffs)</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_d1" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Team Work (Team participant, contribution and commitment to team success)</td>
                                        <td>10</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="10" name="score_d2" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Ability to convey thoughts & feelings with clarity</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_d3" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Integrity, Loyalty & Organizational Ethics</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_d4" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>Follows Organizational Policies and Procedures</td>
                                        <td>5</td>
                                        <td>
                                            <div class="input-group input-group-sm custom-spin-group" style="max-width:220px;">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-spin-minus" type="button">-</button>
                                                </div>
                                                <input type="text" class="form-control score-input" value="0" data-min="0" data-max="5" name="score_d5" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-spin-plus" type="button">+</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="mb-3 mt-4">
                                <label class="form-label">Remarks</label>
                                <textarea class="form-control" name="remarks" rows="3" placeholder="Enter your remarks here..."></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Submit Appraisal</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .custom-spin-group .score-input {
            text-align: center;
            min-width: 50px;
        }
        .custom-spin-group .btn-spin-minus, .custom-spin-group .btn-spin-plus {
            width: 36px;
        }
        .custom-spin-group .dropdown-toggle { min-width: 110px; }
    </style>
    @endpush
    @push('scripts')
    <script>
        // Increment/Decrement logic
        $(document).on('click', '.btn-spin-minus', function() {
            var $input = $(this).closest('.custom-spin-group').find('.score-input');
            var min = parseInt($input.data('min'), 10) || 0;
            var val = parseInt($input.val(), 10) || 0;
            if (val > min) $input.val(val - 1).trigger('change');
        });
        $(document).on('click', '.btn-spin-plus', function() {
            var $input = $(this).closest('.custom-spin-group').find('.score-input');
            var max = parseInt($input.data('max'), 10) || 5;
            var val = parseInt($input.val(), 10) || 0;
            if (val < max) $input.val(val + 1).trigger('change');
        });
    </script>
    @endpush
@endsection
