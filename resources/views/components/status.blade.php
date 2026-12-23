@if($status == 1)
<p class="statuses statuses-blue" style="max-width: 70px;">
    @lang('a.new')
</p>
@elseif($status == 2)
<p class="statuses statuses-red" style="max-width: 90px;">
    @lang('a.canceled')
</p>
@elseif($status == 3)
<p class="statuses statuses-green" style="max-width: 90px;">
    @lang('a.payed')
</p>
@elseif($status == 4)
<p class="statuses statuses-green" style="max-width: 90px;">
    @lang('a.done')
</p>
@elseif($status == 5)
<p class="statuses statuses-blue" style="max-width: 135px;">
    @lang('a.paused')
</p>
@endif