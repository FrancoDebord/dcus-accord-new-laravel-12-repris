@extends('index')

@if (!empty($accord_cooperation))
    @section('title', 'Accord de coopération - ' . $accord_cooperation->intitule)
@else
    @section('title', 'Coopération Universitaires et scientifique')
@endif

@section('meta_facebook')

    @if (!empty($accord_cooperation))
        <meta property="og:url"
            content="{{ route('view_accord', ['id' => $accord_cooperation->id, 'slug' => $accord_cooperation->slug]) }}" />
    @endif
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Coopération inter universitaire - MESRS" />
    <meta property="og:description"
        content="C'est la plateforme des accords de coopération interuniversitaire du Ministère de l'Enseignement Supérieur et de la Recherche Scientifique" />
    <meta property="og:image" content="{{ asset('assets/img/logocus.png') }}" />


@endsection

@section('js')
    {{-- <!-- Load Facebook SDK for JavaScript -->
    <script>(function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.0";
    fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));</script>


<script async defer crossorigin="anonymous"
      src="https://connect.facebook.net/en_US/sdk.js#xfbml=1
           &version={graph-api-version}
           &appId={your-facebook-app-id}
           &autoLogAppEvents=1"
      nonce="FOKrbAYI">
</script>


<script type="text/javascript" async src="https://platform.twitter.com/widgets.js"></script> --}}

@endsection


@section('content')
    <section class="hero_mini d-flex align-items-center mb-0">
        <figure class="relative fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12 mt-md-5">
                    <div class="text-center text-xs pb-2">
                        <span class="px-2 py-1 bg-warning rounded font-weight-bold text-dark z10"><i class="icon-note"></i>
                            Accord</span>
                    </div>
                    @if (!empty($accord_cooperation))
                        <h1 class="top_title text-white text-center" title="{{ $accord_cooperation->intitule }}">
                            {{ \Str::length($accord_cooperation->intitule) > 65
                                ? \Str::limit($accord_cooperation->intitule, 65)
                                : $accord_cooperation->intitule }}
                        </h1>
                    @endif
                </div>
                <div class="col-12 col-md-12   text-muted bold mb-0">
                    <ul class="list-inline text-uppercase text-sm text-white mx-auto text-center py-3">
                        <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top"
                            title="Nombre de vues">
                            <span class="icon-eye col-jaune icon"></span> {{ $accord_cooperation->nb_vues }}
                        </li>
                        <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top"
                            title="Nombre de téléchargements">
                            <span class=" col-jaune icon-arrow-down-circle"></span>
                            {{ $accord_cooperation->nb_telechargements }}
                        </li>
                        <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top"
                            title="Nombre de partenaires">
                            <span class="col-jaune icon-organization"></span>
                            {{ $accord_cooperation->partenaires->count() }}
                        </li>
                        <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top"
                            title="Date de signature">
                            <span class="col-jaune icon-calendar"></span>
                            Signé le {{ date('d/m/Y', strtotime($accord_cooperation->date_premiere_signature ?? $accord_cooperation->date_signature)) }}
                        </li>
                        <li class="list-inline-item tooltipe" data-toggle="tooltip" data-placement="top"
                            title="Type d'accord">
                            <span class="col-jaune icon-tag"></span>
                            <a
                                href="{{ route('view_type_accord', ['id' => $accord_cooperation->id, 'slug' => $accord_cooperation->slug]) }}">
                                {{ $accord_cooperation->type->label() }}</a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
        </div>
    </section>
    <section id="accord" class="why-us py-0 section-bg">
        <div class="container" data-aos="fade-up">

            <div class="row   py-md-2 px-md-4">

                <div class="col-md-12 shadow-sm bg-white py-5 px-md-4 py-md-5">

                    @if (!empty($accord_cooperation))

                        <div class="">
                            <div class=" col-12  ">
                                <div class="section-title">
                                    <h2>Détails sur l'accord</h2>
                                </div>
                            </div>
                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">Résumé </h4>
                            </div>

                            @if ($accord_cooperation->resume != '')
                                <p class="text-justify border_ py-2 px-4 m-3">
                                    {{ $accord_cooperation->resume }}
                                </p>
                            @else
                                <div class="text-justify text-muted border_ py-2 px-4 m-3  text-muted text-sm">
                                    Aucune description disponible pour cet accord.
                                </div>
                            @endif
                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">L'initiateur</h4>
                            </div>
                            <p class="text-justify border_ py-2 px-4 m-3">
                                {{ $accord_cooperation->partenairePrincipal ? $accord_cooperation->partenairePrincipal->intitule : 'Non défini' }}
                            </p>

                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">Description complète</h4>
                            </div>
                            @if ($accord_cooperation->description_complete != null)
                                <p class="text-justify border_ py-2 px-4 m-3">
                                    {{ $accord_cooperation->description_complete }}
                                </p>
                            @else
                                <div class="text-justify text-muted border_ py-2 px-4 m-3  text-muted text-sm">
                                    Aucune description disponible.
                                </div>
                            @endif

                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">Accord cadre de référence</h4>
                            </div>
                            @if ($accord_cooperation->accordParent)
                                <p class="text-justify border_ py-2 px-4 m-3 px-4">
                                    {{ $accord_cooperation->accordParent->intitule }}
                                </p>
                            @else
                                <div class="border_ py-2 px-4 m-3">

                                    <p class="alertalert-warning  text-muted text-sm">
                                        Aucun accord cadre ne chapote pour le moment cet accord de coopération.
                                    </p>
                                </div>
                            @endif

                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">Les partenaires</h4>
                            </div>
                            <div class="border_ py-2 px-4 m-3">
                                <ul class="list-group text-left ml-4">
                                    @forelse ($table_list_partenaires as $partenaire)
                                        <li>
                                            <a href="#">{{ $partenaire }}</a>
                                        </li>
                                    @empty
                                        <p class="alertalert-warning  text-muted text-sm">
                                            Aucun partenaire n'a été associé à cet accord pour le moment.
                                        </p>
                                    @endforelse
                                </ul>
                            </div>


                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">Les structures bénéficiaires</h4>
                            </div>
                            <div class="border_ py-2 px-4 m-3">
                                <ul class="list-group text-left ml-4">
                                    @forelse ($list_structures_beneificaires as $etablissement_cible)
                                        <li>
                                            {{ $etablissement_cible }}
                                        </li>
                                    @empty
                                        <div class="alertalert-warningtext-center  text-muted text-sm">
                                            Aucune structure bénéficiaire n'a été associée à cet accord pour le moment.
                                        </div>
                                    @endforelse
                                </ul>
                            </div>

                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">Étapes de suivi</h4>
                            </div>
                            <div class="border_ py-2 px-4 m-3">
                                <ul class="list-group text-left ml-4">
                                    @forelse ($accord_cooperation->etapes as $etape)
                                        <li>
                                            {{ $etape->intitule }}{{ $etape->pivot->info ? ' (' . $etape->pivot->info . ')' : '' }}
                                            @if ($etape->pivot->date_etape)
                                                depuis le {{ date('d/m/Y', strtotime($etape->pivot->date_etape)) }}
                                            @endif
                                        </li>
                                    @empty
                                        <div class="alertalert-warningtext-center  text-muted text-sm">
                                            Aucune étape de suivi n'a été définie sur cet accord pour le moment.
                                        </div>
                                    @endforelse
                                </ul>
                            </div>

                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">Liste des projets définis</h4>
                            </div>
                            <div class="border_ py-md-2 px-md-4 m-md-3">
                                <ul class="list-group text-left ">
                                    @forelse ($accord_cooperation->projets as $projet)
                                        <li>
                                            <a href="#">{{ $projet->intitule_projet }}</a>
                                        </li>
                                    @empty
                                        <div class="alertalert-warningtext-center text-muted text-sm">
                                            Aucun projet n'a été défini sur cet accord pour le moment.
                                        </div>
                                    @endforelse
                                </ul>
                            </div>


                            <div class=" col-12 ">
                                <h4 class="sect_title mb-3">Liste activités hors projets définies</h4>
                            </div>
                            <div class="border_ py-2 px-4 m-3">
                                <ul class="list-group text-left">
                                    @forelse ($accord_cooperation->activitesHorsProjet as $activite_hors_projet)
                                        <li>
                                            {{ $activite_hors_projet->intitule_activite }}
                                        </li>
                                    @empty

                                        <div class="py-2px-3  text-muted text-sm">
                                            Aucune activité n'a été définie sur cet accord pour le moment.
                                        </div>
                                    @endforelse
                                </ul>
                            </div>


                        </div>
                        @php
                            $file_name = '#';
                            if (!empty($accord_cooperation->document_url)) {
                                $file_name = asset($accord_cooperation->document_url);
                            }

                        @endphp
                        <div class="">
                            @if ($file_name != '#')
                                <!--div>
                                <button class="btn btn-default" id="prev">Précédent</button>
                                <button class="btn btn-default" id="next">Suivant</button>
                                &nbsp; &nbsp;
                                <span>Page: <span id="page_num"></span> / <span id="page_count"></span></span>
                            </div>

                            <canvas id="the-canvas"></canvas-->
                            @endif
                            <div class="row d-flex border_ bge p-3">

                                <!--div class="">
                                    <a class="btn bg-white border_"  href="{{ route('genererPDFAccord', ['id_accord' => $accord_cooperation->id]) }}" target="_blank">
                                        <i class="fa fa-save">&nbsp;</i> Enregistrer
                                    </a>
                                </div-->


                                @if ($file_name != '#')
                                    @auth
                                        <div class="col-6col-sm-4col-md-3">
                                            <a class="btn btn-primary border_ mx-2"
                                                href="{{ route('download_accord', ['id' => $accord_cooperation->id, 'slug' => $accord_cooperation->slug]) }}"
                                                target="_blanck" target="_blank" class="btn-download-accord"
                                                data-id-accord="{{ $accord_cooperation->id }}">
                                                <i class="fa fa-download">&nbsp;</i> TELECHARGER</a>
                                        </div>
                                    @endauth
                                @endif
                                <div class="col-6col-sm-2col-md-2 mx-2 mt-1">
                                    <a class="twitter-share-button"
                                        href="https://twitter.com/intent/tweet?url={{ route('view_accord', ['id' => $accord_cooperation->id, 'slug' => $accord_cooperation->slug]) }}"
                                        data-size="large">
                                        Tweet</a>
                                </div>
                                <div class="fb-share-button col-4col-sm-2col-md-2 mt-1 mx-2"
                                    data-href="{{ route('view_accord', ['id' => $accord_cooperation->id, 'slug' => $accord_cooperation->slug]) }}"
                                    data-layout="button_count" data-size="large">
                                </div>

                                <!-- Your like button code -->
                                <div class="fb-like col-8col-sm-4col-md-5 mt-1"
                                    data-href="{{ route('view_accord', ['id' => $accord_cooperation->id, 'slug' => $accord_cooperation->slug]) }}"
                                    data-width="" data-layout="standard" data-action="like" data-size="large"
                                    {{-- data-share="true" --}}>
                                </div>




                                <!--div class="col-6col-sm-4col-md-3">

                                    <a target="_blank" href="mailto:?subject={{ $accord_cooperation->intitule }}&body=Bonjour, je vous invite à télécharger le document de cet accord. Voici le lien {{ $file_name }}">
                                        <i class="fa fa-envelope">&nbsp;</i> Envoyer par mail
                                    </a>
                                </div-->

                                <!--div class="col-6col-sm-4col-md-3">
                                    <a class="btn bg-white border_" href="{{ $file_name }}" target="_blank" class="btn-view-accord" data-id-accord="{{ $accord_cooperation->id }}" >
                                        <i class="fa fa-eye">&nbsp;</i> {{ $file_name != '#' ? 'LIRE' : 'Aucun fichier à lire' }}</a>
                                </div-->
                            </div>


                            <div class="section-title mt-4">

                                <div class="row text-center">

                                    <!-- Your share button code -->

                                </div>
                            </div>


                        </div>
                    @else
                        <div class="section-title mt-3">
                            <h2>Cet accord que vous voulez visualiser n'existe pas</h2>
                        </div>
                    @endif

                </div>

                <div class="col-12 bg-white shadow-sm  mt-4" id="list_autres_accords">

                    <section class="section-title">
                        <h2>Autres accords de coopération</h2>
                    </section>

                </div>
            </div>


        </div>
        <div>
            @include('autres_accords_new', ['show_btn' => false])
        </div>



    </section>
@endsection
@section('scripts')
    <script src="http://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.0.943/pdf.min.js"></script>
    <style>
        #canvas_container {
            width: 800px;
            height: 450px;
            overflow: auto;
        }

        #canvas_container {
            background: #333;
            text-align: center;
            border: solid 3px;
        }
    </style>
    <script src="//mozilla.github.io/pdf.js/build/pdf.js"></script>

    <script>
        // var url="{{ $file_name }}"
        // If absolute URL from the remote server is provided, configure the CORS
        // header on that server.
        //var url = 'https://raw.githubusercontent.com/mozilla/pdf.js/ba2edeae/web/compressed.tracemonkey-pldi-09.pdf';

        // Loaded via <script> tag, create shortcut to access PDF.js exports.
        var pdfjsLib = window['pdfjs-dist/build/pdf'];

        // The workerSrc property shall be specified.
        pdfjsLib.GlobalWorkerOptions.workerSrc = '//mozilla.github.io/pdf.js/build/pdf.worker.js';

        var pdfDoc = null,
            pageNum = 1,
            pageRendering = false,
            pageNumPending = null,
            scale = 0.8,
            canvas = document.getElementById('the-canvas'),
            ctx = canvas.getContext('2d');

        /**
         * Get page info from document, resize canvas accordingly, and render page.
         * @param num Page number.
         */
        function renderPage(num) {
            pageRendering = true;
            // Using promise to fetch the page
            pdfDoc.getPage(num).then(function(page) {
                var viewport = page.getViewport({
                    scale: scale
                });
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                // Render PDF page into canvas context
                var renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                var renderTask = page.render(renderContext);

                // Wait for rendering to finish
                renderTask.promise.then(function() {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        // New page rendering is pending
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });

            // Update page counters
            document.getElementById('page_num').textContent = num;
        }

        /**
         * If another page rendering in progress, waits until the rendering is
         * finised. Otherwise, executes rendering immediately.
         */
        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        /**
         * Displays previous page.
         */
        function onPrevPage() {
            if (pageNum <= 1) {
                return;
            }
            pageNum--;
            queueRenderPage(pageNum);
        }
        document.getElementById('prev').addEventListener('click', onPrevPage);

        /**
         * Displays next page.
         */
        function onNextPage() {
            if (pageNum >= pdfDoc.numPages) {
                return;
            }
            pageNum++;
            queueRenderPage(pageNum);
        }
        document.getElementById('next').addEventListener('click', onNextPage);

        /**
         * Asynchronously downloads PDF.
         */
        pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
            pdfDoc = pdfDoc_;
            document.getElementById('page_count').textContent = pdfDoc.numPages;

            // Initial/first page rendering
            renderPage(pageNum);
        });
    </script>
    <style>
        #the-canvas {
            border: 1px solid #eee;
            direction: ltr;
            width: 100%;
            background: #333;
            padding: 0 5%;
        }
    </style>
@endsection
