@extends('../layout/' . $layout)

@section('subhead')
    <title>Email Creation Request Form</title>

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000 !important;
            padding: 6px;
            vertical-align: middle;
        }

        .section-title {
            font-weight: bold;
            margin-top: 20px;
        }

        .declaration {
            font-size: 12px;
        }

        .help-box {
            border: 1px solid #000;
            padding: 10px;
            font-size: 13px;
            margin-top: 20px;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Email Creation Request Form</h2>
        <div class="w-sm-auto d-flex mb-3">

        </div>
    </div>



    <div class="box p-5">
        <div class="text-center mb-4">
            <h5 class="mt-2">Email ID Creation and Forwarding Form</h5>
        </div>
        <form>
            <!-- Section 1 -->
            <p class="section-title">1 Requestor's Details</p>
            <table class="table table-bordered">
                <tr>
                    <td>Full Name*</td>
                    <td colspan="2"><input type="text" class="form-control" name="full_name"></td>
                    <td>
                        Type* <br>
                        <input type="checkbox"> New Recruited
                        <input type="checkbox"> Transferred
                        <input type="checkbox"> Existing
                    </td>
                </tr>
                <tr>
                    <td>Company Name*</td>
                    <td colspan="2"><input type="text" class="form-control" name="company_name"></td>
                    <td>Staff ID: <input type="text" class="form-control" name="staff_id"></td>
                </tr>
                <tr>
                    <td>Designation*</td>
                    <td><input type="text" class="form-control" name="designation"></td>
                    <td>Location: <input type="text" class="form-control" name="location"></td>
                    <td>Department* <input type="text" class="form-control" name="department"></td>
                </tr>
                <tr>
                    <td>Existing Email IDs</td>
                    <td colspan="3">
                        1. <input type="email" class="form-control mb-1" name="email1">
                        2. <input type="email" class="form-control mb-1" name="email2">
                        3. <input type="email" class="form-control" name="email3">
                    </td>
                </tr>
                <tr>
                    <td>Declaration</td>
                    <td colspan="3">

                        <p class="text-wrap">I hereby confirm that the new id is requested for business purpose & that the access would not be used for any unauthorized activities. As the owner of the Id, I will take full responsibility for any activities which are performed through this id.</p>
                        <div class="mt-2">

                            <input  type="checkbox" > <b >I agree</b>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Signature*</td>
                    <td><input type="text" class="form-control" name="signature"></td>
                    <td>Date*</td>
                    <td><input type="date" class="form-control" name="date"></td>
                </tr>
            </table>

            <!-- Section 2 -->
            <p class="section-title">2 E Mail Request Details</p>
            <table class="table table-bordered">
                <tr>
                    <td>Email ID Request for*</td>
                    <td colspan="3"><input type="text" class="form-control" name="email_request"></td>
                </tr>
                <tr>
                    <td>Display Name*</td>
                    <td colspan="3"><input type="text" class="form-control" name="display_name"></td>
                </tr>
                <tr>
                    <td>Preferred Mail Client*</td>
                    <td colspan="3">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="client_outlook">
                            <label class="form-check-label">Outlook</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="client_webmail">
                            <label class="form-check-label">Web Mail</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="client_mobile">
                            <label class="form-check-label">Mobile Devices</label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Email Forwarding List</td>
                    <td colspan="3">
                        <textarea class="form-control" rows="2" name="forwarding_list"></textarea>
                    </td>
                </tr>
            </table>

            <!-- Section 3 -->
            <p class="section-title">3 Additional Details</p>
            <table class="table table-bordered">
                <tr>
                    <td>
                        <textarea class="form-control" rows="3" name="additional_details"></textarea>
                    </td>
                </tr>
            </table>

            <!-- Section 4 -->
            <p class="section-title">4 HoBU Acknowledgement</p>
            <table class="table table-bordered">
                <tr>
                    <td>HoBU Name</td>
                    <td><input type="text" class="form-control" name="hobu_name"></td>
                    <td>Email ID</td>
                    <td><input type="email" class="form-control" name="hobu_email"></td>
                </tr>
                <tr>
                    <td>HoBU Signature</td>
                    <td><input type="text" class="form-control" name="hobu_signature"></td>
                    <td>Date</td>
                    <td><input type="date" class="form-control" name="hobu_date"></td>
                </tr>
            </table>

            <!-- Section 5 -->
            <p class="section-title">5 Managing Director's Approval</p>
            <table class="table table-bordered">
                <tr>
                    <td><input type="text" class="form-control" name="md_signature"></td>
                </tr>
            </table>

            <!-- Section 6 -->
            <p class="section-title">6 IT Use Only</p>
            <table class="table table-bordered">
                <tr>
                    <td>Email ID Created As</td>
                    <td><input type="text" class="form-control" name="created_as"></td>
                    <td>Configured Client</td>
                    <td><input type="text" class="form-control" name="configured_client"></td>
                </tr>
                <tr>
                    <td>Creation Date</td>
                    <td><input type="date" class="form-control" name="creation_date"></td>
                    <td>Signature</td>
                    <td><input type="text" class="form-control" name="it_signature"></td>
                </tr>
                <tr>
                    <td>Created By</td>
                    <td><input type="text" class="form-control" name="created_by"></td>
                    <td>Signature</td>
                    <td><input type="text" class="form-control" name="created_signature"></td>
                </tr>
                <tr>
                    <td>IT Manager</td>
                    <td><input type="text" class="form-control" name="it_manager"></td>
                    <td>Signature</td>
                    <td><input type="text" class="form-control" name="it_manager_signature"></td>
                </tr>
            </table>

            <!-- Help Section -->
            <div class="help-box">
                <strong>Help IT to Serve you better:</strong>
                <ol>
                    <li>You must provide all the [*] marked information.</li>
                    <li>Obtain approval from HoBU and Managing Director and physical copies with signature or scanned copies
                        are required to process.</li>
                    <li>You may raise a Help Desk Ticket attaching the soft copy of the filled and signed form.</li>
                    <li>Email ID will be in <code>firstname.lastname@yourbusinessdomain.com</code>. If existing names exist,
                        IDs will be numbered.</li>
                    <li>If an Email ID is not being used for 90 days, it will be blocked automatically.</li>
                    <li>Emails on server cannot be restored if quota 2 GB is exceeded.</li>
                </ol>
            </div>

            <div class="text-center mt-3">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script></script>
@endsection


{{-- details form starts --}}
{{-- <div class="text-center mb-4">
    <h5 class="mt-2">Email ID Creation and Forwarding Form</h5>
</div>

<!-- Section 1 -->
<p class="section-title">1 Requestor's Details</p>
<table class="table table-bordered table-responsive">
    <tr>
        <td>Full Name*</td>
        <td colspan="2"></td>
        <td>
            Type* <br>
            <input type="checkbox"> New Recruited
            <input type="checkbox"> Transferred
            <input type="checkbox"> Existing
        </td>
    </tr>
    <tr>
        <td>Company Name*</td>
        <td colspan="2"></td>
        <td>Staff ID:</td>
    </tr>
    <tr>
        <td>Designation*</td>
        <td></td>
        <td>Location:</td>
        <td>Department*</td>
    </tr>
    <tr>
        <td>Existing Email IDs<br>(If any in requested domain)</td>
        <td colspan="3">
            1. <br>
            2. <br>
            3.
        </td>
    </tr>
    <tr>
        <td>Declaration</td>
        <td colspan="3" class="declaration">
            I hereby confirm that the new id is requested for business purpose & that the access would not be used
            for any unauthorized activities. As the owner of the Id, I will take full responsibility for any
            activities
            which are performed through this id.
        </td>
    </tr>
    <tr>
        <td>Signature*</td>
        <td></td>
        <td>Date*</td>
        <td></td>
    </tr>
</table>

<!-- Section 2 -->
<p class="section-title">2 E Mail Request Details</p>
<table class="table table-bordered">
    <tr>
        <td>Email ID Request for*</td>
        <td colspan="3"></td>
    </tr>
    <tr>
        <td>Display Name*</td>
        <td colspan="3"></td>
    </tr>
    <tr>
        <td>Preferred Mail Client to Access*</td>
        <td colspan="3">
            <input type="checkbox"> 1. Outlook in Workstation
            <input type="checkbox"> 2. Web Mail
            <input type="checkbox"> 3. Mobile Devices
        </td>
    </tr>
    <tr>
        <td>Email Forwarding List</td>
        <td colspan="3"></td>
    </tr>
</table>

<!-- Section 3 -->
<p class="section-title">3 Any Additional Details for mail forward</p>
<table class="table table-bordered">
    <tr>
        <td style="height:60px;"></td>
    </tr>
</table>

<!-- Section 4 -->
<p class="section-title">4 HoBU Acknowledgement</p>
<table class="table table-bordered">
    <tr>
        <td>HoBU Name</td>
        <td></td>
        <td>Email ID</td>
        <td></td>
    </tr>
    <tr>
        <td>HoBU Signature</td>
        <td></td>
        <td>Date</td>
        <td></td>
    </tr>
</table>

<!-- Section 5 -->
<p class="section-title">5 Managing Director's Approval [Signature]</p>
<table class="table table-bordered">
    <tr>
        <td style="height:60px;"></td>
    </tr>
</table>

<!-- Section 6 -->
<p class="section-title">6 IT Use Only</p>
<table class="table table-bordered">
    <tr>
        <td>Email ID Created As</td>
        <td></td>
        <td>Configured Client</td>
        <td></td>
    </tr>
    <tr>
        <td>Creation Date</td>
        <td></td>
        <td>Signature</td>
        <td></td>
    </tr>
    <tr>
        <td>Created By</td>
        <td></td>
        <td>Signature</td>
        <td></td>
    </tr>
    <tr>
        <td>IT Manager</td>
        <td></td>
        <td>Signature</td>
        <td></td>
    </tr>
</table>

<!-- Help Section -->
<div class="help-box">
    <strong>Help IT to Serve you better:</strong>
    <ol>
        <li>You must provide all the [*] marked information.</li>
        <li>Obtain approval from HoBU and Managing Director and physical copies with signature or scanned copies are
            required to process.</li>
        <li>You may raise a Help Desk Ticket attaching the soft copy of the filled and signed form.</li>
        <li>IT Help Desk will receive approved form and will process the request accordingly.</li>
        <li>Email ID will be in <code>firstname.lastname@yourbusinessdomain.com</code>. If existing names exist, the
            email IDs will be numbered.</li>
        <li>If an Email ID is not being used for 90 days from creation date, it will be blocked automatically.</li>
        <li>Emails remaining on the server cannot be restored if its default quota 2 GB is exceeded.</li>
    </ol>
</div> --}}
{{-- ./end details form starts --}}
