<div class="p-4 bg-secondary">
    <div class="row">
        <div class="col-md-7">
            <input id="tipapplied" name="tipapplied" type="hidden" value="0">
            <input id="tip" name="tip" type="number" min="0" value="0" class="form-control form-control-alternative" placeholder="{{ __('Tip')}}">
        </div>
        <div class="col-md-5">
            <button id="tip_btn" type="button" class="btn rounded-pill fw-semibold border-2" 
                    style="background-color: #20B2AA; color: white; border-color: #20B2AA !important;">
                {{ __('Add tip') }}
            </button>
        </div>
    </div>
</div>
<br/>