
<div class="container">

    <div class="row px-md-2 py-2">

        @forelse ($autres_accords as $accord)

        @php
            //dd($accord);

            $image = "default_news.jpg";


        @endphp
           @include('includes.section_accord')
        @empty
            <p class="alertalert-dangertext-center"><span class="icon-info"></span> Aucun accord lié à ce partenaire</p>
        @endforelse


        <div class="col-md-9  mt-4 ">
            <div class="mx-auto_text-center overflow-auto col-md-10">
            @if (method_exists($autres_accords,"links"))

                {{ $autres_accords->fragment("list_autres_accords")->links() }}
            @endif
            </div>
        </div>
        @if(isset($show_btn) && $show_btn!=false)
        <div class="col-12 col-sm-12  mt-2 mb-2 bold text-center mb-5">
                <a href="{{ route("rechercher_accord",["type_document"=>"accord_cooperation","action"=>"search"]) }}#search-accord" class="btn bold border btn-warning btn rounded" style="font-size: 1.2em">

                    Explorer plus d'accords
                    &nbsp;
                    <i class="icon-plus"></i>
                </a>
            </div>
        @endif

    </div>
</div>
