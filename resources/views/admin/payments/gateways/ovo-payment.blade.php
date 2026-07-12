
<div class="form-group row">
    <label class="col-md-4 control-label"> {{__a('enable_disable')}} </label>
    <div class="col-md-8">
        {!! switch_field('ovo_gateway[enable_ovo_transfer]', '', get_option('ovo_gateway.enable_ovo_transfer') ) !!}
    </div>
</div>

<div class="form-group row">
    <label for="ovo_number" class="col-sm-4 control-label"> {{__a('ovo_number')}} </label>
    <div class="col-sm-8">
        <input type="text" class="form-control" id="ovo_number" value="{{ get_option('ovo_gateway.ovo_number') }}" name="ovo_gateway[ovo_number]">
    </div>
</div>

<div class="form-group row">
    <label for="account_name" class="col-sm-4 control-label"> {{__a('account_name')}} </label>
    <div class="col-sm-8">
        <input type="text" class="form-control" id="account_name" value="{{ get_option('ovo_gateway.account_name') }}" name="ovo_gateway[account_name]">
    </div>
</div>







