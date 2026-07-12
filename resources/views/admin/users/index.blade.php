@extends('layouts.admin')

@section('content')

    <form method="get">


        <div class="row">

            <div class="col-md-5">
                <div class="input-group">
                    <select name="status" class="mr-3">
                        <option value="">{{__a('set_status')}}</option>

                        <option value="1">Aktif</option>
                        <option value="2">Blok</option>
                    </select>

                    <button type="submit" name="bulk_action_btn" value="update_status" class="btn btn-primary mr-2">{{__a('update')}}</button>
                    <button type="submit" name="bulk_action_btn" value="delete" class="btn btn-danger delete_confirm"> <i class="la la-trash"></i> {{__a('delete')}}</button>
                </div>
            </div>

            <div class="col-md-7">

                <div class="search-filter-form-wrap mb-3">
                    <div class="input-group">
                        <input type="text" class="form-control mr-3" name="q" value="{{request('q')}}" placeholder="Filter dari nama, Email">
                        <select name="filter_status" class="mr-3">
                            <option value="">Status</option>
                            <option value="1" {{selected(1, request('filter_status'))}} > Aktif </option>
                            <option value="2" {{selected(2, request('filter_status'))}} > Diblok </option>
                        </select>
                        <select name="filter_user_group" class="mr-3">
                            <option value="">Pengguna</option>
                            <option value="student" {{selected('student', request('filter_user_group'))}} > Siswa </option>
                            <option value="instructor" {{selected('instructor', request('filter_user_group'))}} > Tutor </option>
                            <option value="admin" {{selected('admin', request('filter_user_group'))}} > Admin </option>

                        </select>

                        <button type="submit" class="btn btn-primary btn-purple"><i class="la la-search-plus"></i> Hasil Filter</button>
                    </div>
                </div>
            </div>

        </div>


        @if($users->total())

            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th><input class="bulk_check_all" type="checkbox" /></th>
                            <th>{{ trans('admin.name') }}</th>
                            <th>{{ trans('admin.email') }}</th>
                            <th>{{__a('type')}}</th>
                        </tr>
                        @foreach($users as $u)
                            <tr>
                                <td>
                                    <label>
                                        <input class="check_bulk_item" name="bulk_ids[]" type="checkbox" value="{{$u->id}}" />
                                        <small class="text-muted">#{{$u->id}}</small>
                                    </label>
                                </td>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>

                                    @if($u->isAdmin)
                                        <span class="badge badge-success">Admin</span>
                                    @elseif($u->isInstructor)
                                        <span class="badge badge-info">Tutor</span>
                                    @else
                                        <span class="badge badge-dark">Siswa</span>
                                    @endif

                                    @if($u->active_status == 2)
                                        <span class="badge badge-danger">Diblok</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>


                    {!! $users->appends(request()->input())->links() !!}

                </div>
            </div>

        @else
            {!! no_data() !!}
        @endif

    </form>

@endsection
