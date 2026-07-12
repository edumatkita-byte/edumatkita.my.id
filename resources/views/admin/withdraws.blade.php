@extends('layouts.admin')


@section('page-header-right')

    <a href="{{route('withdraws')}}" class="btn btn-dark ml-2" > <i class="la la-clock-o"></i> Pending</a>
    <a href="{{route('withdraws', ['status' => 'success'])}}" class="btn btn-success ml-2" > <i class="la la-check-circle"></i> Success</a>
    <a href="{{route('withdraws', ['status' => 'rejected'])}}" class="btn btn-warning ml-2" > <i class="la la-exclamation-circle"></i> Rejected</a>
    <a href="{{route('withdraws', ['status' => 'all'])}}" class="btn btn-light ml-2" > <i class="la la-th-list"></i> All</a>

@endsection

@section('content')

    <div class="withdraws-list-wrap">

        <form action="" method="get">


            @if($withdraws->count() > 0)

                <div class="row">

                    <div class="col-md-5">
                        <div class="input-group">
                            <select name="update_status" class="mr-3">
                                <option value="">{{__a('set_status')}}</option>

                                <option value="pending">Ditunda</option>
                                <option value="approved">Disetujui</option>
                                <option value="rejected">Ditolak</option>
                            </select>

                            <button type="submit" name="bulk_action_btn" value="update_status" class="btn btn-primary mr-2">{{__a('update')}}</button>
                            <button type="submit" name="bulk_action_btn" value="delete" class="btn btn-danger delete_confirm"> <i class="la la-trash"></i> {{__a('delete')}}</button>
                        </div>
                    </div>
                </div>



                <p class="text-muted my-3"> <small>Menampilkan {{$withdraws->count()}} dari {{$withdraws->total()}} hasil</small> </p>



                <table class="table table-bordered table-striped">
                    <tr>
                        <th><input class="bulk_check_all" type="checkbox" /></th>
                        <th>{{__a('amount')}}</th>
                        <th>{{__a('details')}}</th>
                        <th>{{__a('time')}}</th>
                    </tr>

                    @foreach($withdraws as $withdraw)

                        <tr>

                            <td>
                                <label>
                                    <input class="check_bulk_item" name="bulk_ids[]" type="checkbox" value="{{$withdraw->id}}" />
                                    <small class="text-muted">#{{$withdraw->id}}</small>
                                </label>
                            </td>
                            <td>
                                <h6 class="mb-4">Jumlah: <strong>{!! price_format($withdraw->amount) !!}</strong> {!! $withdraw->status_context !!} </h6>
                                <h6>Metode: <strong>{{array_get($withdraw->method_data, 'method_name')}}</strong></h6>


                            </td>

                            <td>

                                @if(is_array(array_get($withdraw->method_data, 'form_fields')))
                                    @foreach(array_get($withdraw->method_data, 'form_fields') as $field)
                                        <p class="mb-0"> {{array_get($field, 'label')}} : <strong>{!! array_get($field, 'value') !!}</strong></p>
                                    @endforeach
                                @endif

                                <p>Deskripsi : {{clean_html($withdraw->description)}}</p>

                            </td>

                            <td>{{ \Carbon\Carbon::parse($withdraw->created_at)->locale('id')->isoFormat('D MMMM Y') }}</td>
                        </tr>

                    @endforeach

                </table>


                {!! $withdraws->appends(request()->input())->links() !!}

            @else
                {!! no_data() !!}
            @endif

        </form>



    </div>


@endsection
