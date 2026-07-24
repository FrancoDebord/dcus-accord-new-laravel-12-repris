@isset($accord_cadre)

<div class="col-12 col-md-6  ">
    <div class=" mb-3 border bg-white rounded shadow-sm pt-4 pb-4  mb-3">
        <div class=" px-4 py-2">

            <a href="{{ route("view_accord_cadre",["id"=>$accord_cadre->id,"slug"=>$accord_cadre->slug]) }}">
                @php
                    $class_mtop="mt-1";
                @endphp
            </a>

        </div>
        <div class="col-12 {{ $class_mtop }} min-h-2 border-l-4 border-yellow">
            <h5 class="titre_accord_liste mb-2">
                <a title="{{ $accord_cadre->intitule_accord_cadre }}"
                    href="{{ route("view_accord_cadre",["id"=>$accord_cadre->id,"slug"=>$accord_cadre->slug]) }}">
                    {{ substr($accord_cadre->intitule_accord_cadre,0,90) }}
                    {{ strlen($accord_cadre->intitule_accord_cadre)>90?'...' :''}}
                </a>
            </h4>
        </div>
             <div class="col-12 col-md-12 text-sm  text-muted bold mb-0">
                <ul class="list-inline text-uppercase text-sm font-weight-normal">
                <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top" title="Nombre de vues"><span class="icon-eye"></span> {{$accord_cadre->nb_vues}} </li>
                <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top" title="Nombre de téléchargements"><span class=" icon-arrow-down-circle"></span> {{$accord_cadre->nb_download}} </li>
                <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top" title="Date de signature"><span class="icon-calendar"></span> Signé le {{date("d/m/Y",strtotime($accord_cadre->date_premiere_signature_accord_cadre))}}</li>
                </ul>
            </div>
              @php
                $file_name = "#";
                if(!empty($accord_cadre->document)){
                    $file_name = asset("storage/files/accord_cadre_cooperation/".$accord_cadre->document);
                }
                @endphp
            <div class="col-12 col-md-12 bold mb-0 mt-2 d-flex">
                @if($file_name!="#")
                <div>
                    <a href="{{route('download_accord',["id"=>$accord_cadre->id,
                    "slug"=>$accord_cadre->slug."-"])}}" target="_blanck"
                    class=" btn btn-primary roundedhover-shadow btn-block_ bold
                    text-uppercase border ">Télécharger <i class="icon-doc"></i></a>
                </div>
                @else
                <div>
                    <a title="Fichier indisponible !" href="{{route('download_accord',["id"=>$accord_cadre->id,
                    "slug"=>$accord_cadre->slug."-"])}}" target="_blanck"
                    class=" btn btn-default roundedhover-shadow btn-block_ bold
                    text-uppercase border text-muted bge">Télécharger <i class="icon-doc"></i></a>
                </div>
                @endif

                <div>
                    <a href="{{ route("view_accord_cadre",
                    ["id"=>$accord_cadre->id,"slug"=>$accord_cadre->slug]) }}"
                    class=" btn btn-outline-default border-0 btn-block_
                    bold text-uppercase border ">Lire <i class="icon-arrow-right"></i></a>
                </div>
            </div>

    </div>
</div>
@endisset
