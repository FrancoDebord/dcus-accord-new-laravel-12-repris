@if(isset($partenaire) && $partenaire)
<div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="row presentation-partenaire border bg-white shadow-sm rounded  m-1 mb-2">
        <div class="col-12 border-l-4 border-yellow text-uppercase zone-nom-partenaire" >
             <div class="pt-3 pl-3 pr-3 pb-1">
                @if($partenaire->logo)
                <a href="{{ route("presentationDetailleePartenaire",
                ["id"=>$partenaire->id,"slug"=>$partenaire->slug?$partenaire->slug:'-']) }}">
                    <img src="{{ asset($partenaire->logo) }}" class="partenaire-logo float-md-right" alt="{{$partenaire->logo}}">
                </a>
                @endif
			   	@if($partenaire->pays)
                <span class="badge badge-default border font-bold"><small>
                    {{$partenaire->pays? $partenaire->pays->nom_pays:''}}</small>
			   	</span>
			   	@endif
                <br><a class="bold" href="{{ route("presentationDetailleePartenaire",
                ["id"=>$partenaire->id,"slug"=>$partenaire->slug?$partenaire->slug:'-']) }}">
                    {{ $partenaire->sigle }}
                </a>
            <br>
                <span class="text-nom-complet-partenaire text-gray-500 text-sm"> ({{ $partenaire->nom_structure }})</span>
             </div>

        </div>

        <div class="pb-3 pl-3 pr-3 pb-1">
            <div class="col-12 mb-2"  >
                <a href="{{ route("presentationDetailleePartenaire",
                ["id"=>$partenaire->id,"slug"=>$partenaire->slug?$partenaire->slug:'-']) }}" class="text-primary">
                <small ><span class="badgebadge-dark">{{ count($partenaire->accordsCooperations) }}</span>
                    accord{{ count($partenaire->accordsCooperations)>1?'s':'' }} de coopération</small></a>
            </div>

            <div class="col-12 zone-en-savoir-plus text-xs hover-shadow-lg font-weight-bold">
                <a href="{{ route("presentationDetailleePartenaire",
                ["id"=>$partenaire->id,"slug"=>$partenaire->slug?$partenaire->slug:'-']) }}"
                class="en-savoir-plus-partenaire text-small text-uppercase  btn_btn-link _btn-block">

                    En savoir plus <i class="icon-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endif
