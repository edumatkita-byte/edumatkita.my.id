<div id="checkoutOvoPaymentWrap">

    <p>Detail Akun Ovo</p>

    <div class="row">
        <dl class="param mb-2 col-sm-6">
            <dt>{{__t('ovo_number')}}</dt>
            <dd> {{get_option('ovo_gateway.ovo_number') }} </dd>
        </dl> 
        <dl class="param mb-2 col-sm-6">
            <dt>{{__t('account_name')}}</dt>
            <dd> {{get_option('ovo_gateway.account_name') }}</dd>
        </dl>             
        
    </div>

    <div class="ovo-payment-instruction-wrap mt-2 mb-3 border p-4">
        <p><strong>Note:</strong> Tulis informasi Ovo di atas, Anda perlukan untuk membayar di akun Ovo ini secara manual. </p>
        <h5 class="text-muted">{{__t('ovo_payment_instruction')}}</h5>
    </div>

    <div class="row">
        <div class="col-md-12">

            <form action="{{route('ovo_transfer_submit')}}" id="ovoTransferForm" class="form-horizontal" method="post" enctype="multipart/form-data" > @csrf

                <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ovo_number"> {{__t('ovo_number')}} </label>
                            <input type="text" class="form-control" id="ovo_number" value="{{ old('ovo_number') }}" name="ovo_number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="account_name" >{{__t('account_name')}} </label>

                            <input type="text" class="form-control" id="account_name" value="{{ old('account_name') }}" name="account_name">

                        </div>
                    </div>


                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-purple btn-lg" id="ovo-payment-form-btn">
                        <span class="enroll-course-btn-text mr-4 border-right pr-4">Saya Bayar</span>
                        <span class="enroll-course-btn-price">{!! price_format($cart->total_amount) !!}</span>
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>


