
<div class="container">

    <div class="row px-md-2 py-2">

        {{-- <div class="col-12"> --}}

            @forelse ($autres_accords as $accord)
    
            @php
                //dd($accord);
    
                $image = "default_news.jpg";
    
    
            @endphp
            <div class="col-12 col-md-6">

                @include('includes.section_accord_autre')
            </div>
              
            @empty
                <p class="alertalert-dangertext-center"><span class="icon-info"></span> Aucun accord lié à ce partenaire</p>
            @endforelse 
        {{-- </div> --}}
        <div class="col-12 col-md-10 offset-md-1 text-center mt-4 ">
            {{-- <div class="mx-auto text-center overflow-auto"> --}}
            @if (method_exists($autres_accords,"links"))
                {{ $autres_accords->fragment("list_autres_accords")->links() }}
            @endif
            {{-- </div> --}}
        </div>
        
        
        @if(isset($show_btn) && $show_btn!=false)
        <div class="col-12 col-sm-12  mt-2 mb-2 bold text-center mb-5">
                <a href="{{ route("rechercher_accord",
                ["type_document"=>"accord_cooperation","action"=>"search"]) }}#search-accord"
                class="btn bold border btn-warning btn rounded" style="font-size: 1.2em">

                    Explorer plus d'accords
                    &nbsp;
                    <i class="icon-plus"></i>
                </a>
            </div>
        @endif

    </div>
</div>
