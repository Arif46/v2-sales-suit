<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $country->name }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">ISO3:</div>
        <div class="tbl-cell">{{ $country->iso_3166_3 }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Full Name:</div>
        <div class="tbl-cell">{{ $country->full_name }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Country code:</div>
        <div class="tbl-cell">{{ $country->country_code }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Citizenship:</div>
        <div class="tbl-cell">{{ $country->citizenship }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Capital:</div>
        <div class="tbl-cell">{{ $country->capital }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Currency:</div>
        <div class="tbl-cell">{{ $country->currency_code }} ({{ $country->currency_symbol }})</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Calling code:</div>
        <div class="tbl-cell">{{ $country->calling_code }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($country->status == 1)
            {{ 'On' }}
            @else
            {{ 'Off' }}
            @endif
        </div>
    </div>
    @if($country->status_by != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Approval Updated by:</div>
        <div class="tbl-cell">{{ $country->status_by_data->name }}</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Flag:</div>
        <div class="tbl-cell">
            <img class="img-responsive"  style="height: 30px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($country->iso_3166_2).'.svg' }}" alt="Flag">
        </div>
    </div>
</div>