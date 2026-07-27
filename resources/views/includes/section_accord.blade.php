@isset($accord)
    <div class="col-12  ">
        <div class=" mb-3 border bg-white rounded shadow-sm pt-4 pb-4  mb-2">
            <div class="text-uppercase">

                <a href="{{ route('view_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}">
                    @php
                        $class_mtop = 'mt-1';
                    @endphp
                    @if ($accord->natures->isNotEmpty())
                        <span class="nature_accord_span">
                            {{ $accord->natures->pluck('intitule_nature')->implode(', ') }}
                        </span>

                        @php
                            $class_mtop = 'mtop-30';
                        @endphp
                    @endif

                </a>

            </div>
            <div class="col-12 {{ $class_mtop }} min-h-2 border-l-4 border-yellow">
                <h5 class="titre_accord_liste mb-2">
                    <a title="{{ $accord->intitule }}"
                        href="{{ route('view_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}">
                        {{ substr($accord->intitule, 0, 90) }} {{ strlen($accord->intitule) > 90 ? '...' : '' }}
                    </a>
                   </h5>
            </div>
            <div class="col-12 col-md-12 text-sm  text-muted bold mb-0">
                <ul class="list-inline text-uppercase text-sm font-weight-normal">
                    <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top" title="Nombre de vues">
                        <span class="icon-eye"></span> {{ $accord->nb_vues }}
                    </li>
                    <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top"
                        title="Nombre de téléchargements"><span class=" icon-arrow-down-circle"></span>
                        {{ $accord->nb_telechargements }} </li>
                    <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top"
                        title="Nombre de partenaires"><span class="icon-organization"></span>
                        {{ $accord->partenaires->count() }} </li>
                    <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top"
                        title="Date de signature"><span class="icon-calendar"></span> Signé le
                        {{ date('d/m/Y', strtotime($accord->date_premiere_signature)) }}</li>
                    <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top" title="Type d'accord">
                        <span class="icon-tag"></span> <a
                            href="{{ route('view_type_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}">
                            {{ $accord->type->label() }}</a>
                    </li>
                </ul>
            </div>
            @php
                $file_name = '#';
                if (!empty($accord->document_url)) {
                    $file_name = asset($accord->document_url);
                }
            @endphp
            <div class="col-12 col-md-12 bold mb-0 mt-2 d-flex">
                @if ($file_name != '#')

                    @auth

                        {{-- <div>
                            <a href="{{ route('download_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}"
                                target="_blanck"
                                class=" btn btn-primary roundedhover-shadow btn-block_ bold
                            text-uppercase border ">Télécharger
                                <i class="icon-doc"></i></a>
                        </div> --}}
                    @endauth
                @else
                    @auth

                        {{-- <div>
                            <a title="Fichier indisponible !"
                                href="{{ route('download_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}"
                                target="_blanck"
                                class=" btn btn-default roundedhover-shadow btn-block_ bold
                            text-uppercase border text-muted bge">Télécharger
                                <i class="icon-doc"></i></a>
                        </div> --}}
                    @endauth
                @endif

                <div>
                    <a href="{{ route('view_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}"
                        class=" btn btn-outline-default border-0 btn-block_
                                bold text-uppercase border ">Lire
                        <i class="icon-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    @endif
