@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Details</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        fieldset,
        legend {
            all: revert;
        }

        legend {
            color: #000;
            font-weight: bold;
        }

        .field-set-office-contact {
            border-color: #a74eff73;
            border-style: solid;
        }

        .field-set-personal-contact {
            border-color: #3bfb5d75;
            border-style: solid;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">New Salary</h2>
    </div>

    <div class="box p-5">
        <form action="" id="form_contact">

            <fieldset class="field-set-office-contact">
                <legend>Salary Master</legend>
                <div class="container">
                    <div class="row">


                    </div>
                </div>
            </fieldset>

            <fieldset class="field-set-personal-contact mt-3">
                <legend>Details</legend>
                <div class="container">
                    <div class="row">



                    </div>
                </div>
            </fieldset>
        </form>
    </div>
@endsection

@section('script')
    <script></script>
@endsection
