@foreach ($sale as $item)
   @if($item->special_price != 0)
    <div class="row align-items-center mb-5">
        <div class="col-md-3 mb-5">
            {{-- <img class="img-fluid" src="{{ URL::asset('images/898114526b2513697df113fa0ef45a85.jpg') }}"> --}}
            <img class="lazy img-fluid" src="/images/preloader.gif" data-src="{{$item->avatar_cube}}" alt="{{$item->title}} - @lang('a.catalog') {{env('APP_NAME')}}." 
                      title="{{$item->title}} - @lang('a.catalog') {{env('APP_NAME')}}.">
        </div>
        <div class="col-md-6">
          {{--<a href="/{{App::getLocale()}}/product/{{ $item->link }}">
            
          </a> --}}
          <h2 style="font-size:18px;">{{ $item->title }}</h2>
          {{-- <p>{{ $item->short_descr }}</p> --}}
          <p>{!! $item->sale_descr !!}</p>
        </div>
        <div class="col-md-3 text-center">
          @php $discount = round(100 - ($item->special_price * 100 / $item->price)) @endphp

          @if($discount >= 30 && $discount < 40)
            <img class="img-fluid" src="{{ URL::asset('images/discount30.png') }}" width="150">
          @elseif($discount >= 40 && $discount < 50)
            <img class="img-fluid" src="{{ URL::asset('images/discount40.png') }}" width="150">
          @elseif($discount >= 50 && $discount < 60)
            <img class="img-fluid" src="{{ URL::asset('images/discount50.png') }}" width="150">
          @endif
        </div>
    </div>
  @endif    
@endforeach




{{-- <div class="table-wrap">
    <table class="outlet">
      <thead>
        <tr>
          <th>Номенклатура</th>
          <th>Знижка, %</th>
          <th>Вартість, €</th>
          <th>Вартість після знижки</th>
          <th>Cума знижки,€</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td data-label="Услуга">Мобильная верстка</td>
          <td data-label="Описание">Верстка под телефоны</td>
          <td data-label="Цена">$3000</td>
          <td data-label="Скидка">50%</td>
          <td data-label="Скидка">50%</td>
        </tr>
        <tr>
          <td data-label="Услуга">Посадка на CMS WordPress</td>
          <td data-label="Описание">Создание сайта с админ. панелью</td>
          <td data-label="Цена">$3000</td>
          <td data-label="Скидка">30%</td>
          <td data-label="Скидка">50%</td>
        </tr>
      </tbody>
  </table>
  </div> --}}