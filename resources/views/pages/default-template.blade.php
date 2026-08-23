<x-guest-layout>
    <main class="main">
      <div class="section-box">
        <div class="breadcrumbs-div">
          <div class="container">
            <ul class="breadcrumb">
              <li><a class="font-xs color-gray-1000" href="{{ url('/') }}">Home</a></li>
              <li><a class="font-xs color-gray-500" href="shop-cart.html"> {{ $contentMain->name }}</a></li>
            </ul>
          </div>
        </div>
      </div>
      <section class="section-box">
        <div class="container">
            <div class="row">
                {!! $contentMain->description !!}
            </div>
        </div>
      </section>
      
    </main>
</x-guest-layout>