@extends('../layout/' . $layout)

@section('subhead')
    <title>Assigned Permissions</title>
@endsection


@section('subcontent')
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        ul,
        #myUL {
            list-style-type: none;
        }

        #myUL {
            margin: 0;
            padding: 0;
        }

        .caret {
            cursor: pointer;
            -webkit-user-select: none;
            /* Safari 3.1+ */
            -moz-user-select: none;
            /* Firefox 2+ */
            -ms-user-select: none;
            /* IE 10+ */
            user-select: none;

        }

        .caret::before {
            content: "\25B6";
            color: #34328f;
            display: inline-block;
            margin-right: 6px;
        }

        .caret-down::before {
            -ms-transform: rotate(90deg);
            /* IE 9 */
            -webkit-transform: rotate(90deg);
            /* Safari */
            transform: rotate(90deg);
        }

        .nested {
            display: none;
        }

        .active {
            display: block;
        }
    </style>

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Assigned Permission</h2>
    </div>

    <div class="box p-5">

        <div class="card">
            @isset($role_id)
                <form action="{{ route('update.assignpermission', $role_id) }}" method="POST">
                @else
                    <form action="{{ route('store.assignpermission') }}" method="POST">
                    @endisset

                    <div class="card-body">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-label-group in-border mt-3">
                                    @isset($role_id)
                                        <input hidden type="text" name="role_id" value="{{ $role_id }}">
                                    @endisset
                                    <select @isset($role_id)
                                        disabled
                                    @endisset class="custom-select w-100 form-control select2" id="role_id" name="role_id"
                                        required>
                                        <option value="">Select Role</option>
                                        @foreach ($roles as $role)
                                            <option
                                                @isset($role_id)
                                            {{ $role->id == $role_id ? 'selected' : '' }}
                                        @endisset
                                                value="{{ $role->id }}">{{ $role->name_en }}</option>
                                        @endforeach
                                    </select>
                                    <label for="role_id">Role Name</label>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <ul id="myUL">
                                    @foreach ($sidemenu as $sm)
                                        <li>
                                            <input type="checkbox"
                                                @isset($role_permissions)
                                            @if (in_array($sm['title'], $role_permissions))
                                                checked
                                            @endif
                                        @endisset
                                                name="permisssions[]" value="{{ $sm['title'] }}" id="">
                                            <b><i>{{ $sm['title'] }}</i></b>

                                            @if (isset($sm['sub_menu']))
                                                <span class="caret"></span>
                                            @endif

                                            <style>
                                                .table tr td {
                                                    width: 10%;
                                                }
                                            </style>
                                            @if (isset($sm['sub_menu']))
                                                <ul class="nested">
                                                    @foreach ($sm['sub_menu'] as $subMenuKey => $subMenu)
                                                        <li style="margin-left: 25px;">
                                                            <input type="checkbox" name="permisssions[]"
                                                                value="{{ $subMenu['title'] }}" id=""
                                                                @isset($role_permissions)
                                                            @if (in_array($subMenu['title'], $role_permissions))
                                                                checked
                                                            @endif
                                                        @endisset>

                                                            <b>{{ $subMenu['title'] }}</b>
                                                            @if (isset($subMenu['sub_menu']))
                                                                <span class="caret"></span>
                                                            @elseif (isset($subMenu['actions']))
                                                                <div class="d-flex flex-wrap gap-3 border rounded p-2 mt-2 mb-2">
                                                                    @foreach ($subMenu['actions'] as $permKey => $permLabel)
                                                                        <label class="mb-0">
                                                                            <input type="checkbox" name="permisssions[]" value="{{ $permKey }}"
                                                                                @if (in_array($permKey, $role_permissions)) checked @endif>
                                                                            &nbsp;{{ $permLabel }}
                                                                        </label>
                                                                    @endforeach
                                                                </div>
                                                            @else
                                                                <table class="table table-sm table-bordered mt-2 mb-2">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td class="table-primary">
                                                                                <input type="checkbox" name="permisssions[]"
                                                                                    {{-- value="{{ $lastSubMenu['title'] }}-Create"
                                                                                    id="" --}}
                                                                                    @isset($role_permissions)
                                                                                    {{-- @if (in_array($lastSubMenu['title'] . '-Create', $role_permissions))
                                                                                        checked
                                                                                    @endif --}}
                                                                                @endisset>
                                                                                &nbsp;Create
                                                                            </td>
                                                                            <td class="table-warning">
                                                                                <input type="checkbox" name="permisssions[]"
                                                                                    value="{{ $subMenu['title'] }}-Update"
                                                                                    id=""
                                                                                    @if (in_array($subMenu['title'] . '-Update', $role_permissions)) checked @endif>
                                                                                &nbsp;Update
                                                                            </td>
                                                                            <td class="table-success">
                                                                                <input type="checkbox" name="permisssions[]"
                                                                                    value="{{ $subMenu['title'] }}-View"
                                                                                    id=""
                                                                                    @if (in_array($subMenu['title'] . '-View', $role_permissions)) checked @endif>
                                                                                &nbsp;View
                                                                            </td>
                                                                            <td class="table-info">
                                                                                <input type="checkbox" name="permisssions[]"
                                                                                    value="{{ $subMenu['title'] }}-Print"
                                                                                    id=""
                                                                                    @if (in_array($subMenu['title'] . '-Print', $role_permissions)) checked @endif>
                                                                                &nbsp;Print
                                                                            </td>
                                                                            <td class="table-danger">
                                                                                <input type="checkbox" name="permisssions[]"
                                                                                    value="{{ $subMenu['title'] }}-Delete"
                                                                                    id=""
                                                                                    @if (in_array($subMenu['title'] . '-Delete', $role_permissions)) checked @endif>
                                                                                &nbsp;Delete
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            @endif



                                                            @if (isset($subMenu['sub_menu']))
                                                                <ul class="nested">
                                                                    @foreach ($subMenu['sub_menu'] as $lastSubMenuKey => $lastSubMenu)
                                                                        <li style="margin-left: 25px;">
                                                                            <input type="checkbox" name="permisssions[]"
                                                                                value="{{ $lastSubMenu['title'] }}"
                                                                                id=""
                                                                                @isset($role_permissions)
                                                                    @if (in_array($lastSubMenu['title'], $role_permissions))
                                                                        checked
                                                                    @endif
                                                                @endisset>
                                                                            <b>
                                                                                {{ $lastSubMenu['title'] }}
                                                                            </b>
                                                                            <table
                                                                                class="table table-sm table-bordered mt-2 mb-2">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td class="table-primary">
                                                                                            <input type="checkbox"
                                                                                                name="permisssions[]"
                                                                                                value="{{ $lastSubMenu['title'] }}-Create"
                                                                                                id=""
                                                                                                @if (in_array($lastSubMenu['title'] . '-Create', $role_permissions)) checked @endif>
                                                                                            &nbsp;Create
                                                                                        </td>
                                                                                        <td class="table-warning">
                                                                                            <input type="checkbox"
                                                                                                name="permisssions[]"
                                                                                                value="{{ $lastSubMenu['title'] }}-Update"
                                                                                                id=""
                                                                                                @if (in_array($lastSubMenu['title'] . '-Update', $role_permissions)) checked @endif>
                                                                                            &nbsp;Update
                                                                                        </td>
                                                                                        <td class="table-success">
                                                                                            <input type="checkbox"
                                                                                                name="permisssions[]"
                                                                                                value="{{ $lastSubMenu['title'] }}-View"
                                                                                                id=""
                                                                                                @if (in_array($lastSubMenu['title'] . '-View', $role_permissions)) checked @endif>
                                                                                            &nbsp;View
                                                                                        </td>
                                                                                        <td class="table-info">
                                                                                            <input type="checkbox"
                                                                                                name="permisssions[]"
                                                                                                value="{{ $lastSubMenu['title'] }}-Print"
                                                                                                id=""
                                                                                                @if (in_array($lastSubMenu['title'] . '-Print', $role_permissions)) checked @endif>
                                                                                            &nbsp;Print
                                                                                        </td>
                                                                                        <td class="table-danger">
                                                                                            <input type="checkbox"
                                                                                                name="permisssions[]"
                                                                                                value="{{ $lastSubMenu['title'] }}-Delete"
                                                                                                id=""
                                                                                                @if (in_array($lastSubMenu['title'] . '-Delete', $role_permissions)) checked @endif>
                                                                                            &nbsp;Delete
                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>

                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6 float-end">
                                <button type="submit" class="btn btn-sm btn-success">
                                    Save
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
        </div>

    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.select2').select2();

        var toggler = document.getElementsByClassName("caret");
        var i;

        for (i = 0; i < toggler.length; i++) {
            toggler[i].addEventListener("click", function() {
                this.parentElement.querySelector(".nested").classList.toggle("active");
                this.classList.toggle("caret-down");
            });
        }
    </script>
@endsection
