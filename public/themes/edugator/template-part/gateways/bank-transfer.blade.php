<div id="checkoutBankPaymentWrap">

    <p>Detail Rekening Bank</p>

    <div class="row">
        <dl class="param mb-2 col-sm-6">
            <dt>{{__t('bank_name')}}</dt>
            <dd> {{get_option('bank_gateway.bank_name') }}</dd>
        </dl>
        <dl class="param mb-2 col-sm-6">
            <dt>{{__t('account_number')}}</dt>
            <dd> {{get_option('bank_gateway.account_number') }} </dd>
        </dl>
        <dl class="param mb-2 col-sm-6">
            <dt>{{__t('branch_name')}}</dt>
            <dd>{{get_option('bank_gateway.branch_name') }}</dd>
        </dl>

        <dl class="param mb-2 col-sm-6">
            <dt>{{__t('branch_address')}}</dt>
            <dd>{{get_option('bank_gateway.branch_address') }}</dd>
        </dl>

        <dl class="param mb-2 col-sm-6">
            <dt>{{__t('account_name')}}</dt>
            <dd>{{get_option('bank_gateway.account_name') }}</dd>
        </dl>

        
    </div>

    <div class="bank-payment-instruction-wrap mt-2 mb-3 border p-4">
        <p><strong>Note:</strong> Tulis informasi Bank di atas, Anda perlukan untuk membayar di rekening bank ini secara manual. </p>
        <h5 class="text-muted">{{__t('bank_payment_instruction')}}</h5>
    </div>

    <div class="row">
        <div class="col-md-12">

            <form action="{{route('bank_transfer_submit')}}" id="bankTransferForm" class="form-horizontal" method="post" enctype="multipart/form-data" > @csrf

                <div class="row">
                    

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="account_number"> {{__t('account_number')}} </label>
                            <input type="text" class="form-control" id="account_number" value="{{ old('account_number') }}" name="account_number">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="branch_name"> {{__t('branch_name')}} </label>
                            <input type="text" class="form-control" id="branch_name" value="{{ old('branch_name') }}" name="branch_name" >

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="branch_address"> {{__t('branch_address')}} </label>
                            <input type="text" class="form-control" id="branch_address" value="{{ old('branch_address') }}" name="branch_address">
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
                    <button type="submit" class="btn btn-purple btn-lg" id="bank-payment-form-btn">
                        <span class="enroll-course-btn-text mr-4 border-right pr-4">Saya Bayar</span>
                        <span class="enroll-course-btn-price">{!! price_format($cart->total_amount) !!}</span>
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>


