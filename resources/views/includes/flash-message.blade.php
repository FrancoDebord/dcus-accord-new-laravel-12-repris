<div class="fixed-top">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                @if (session()->has('success'))
                <div class="rounded-0 alert alert-success alert-dismissible">
                    <strong>Bravo !</strong><br/>  {!! session()->get('success') !!}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
                @endif

                @if (session()->has('error'))
                <div class="rounded-0 alert alert-danger alert-dismissible">
                    <strong>Erreur !</strong><br/>  {!! session()->get('error') !!}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
                @endif
                @if (session()->has('warning'))
                <div class="rounded-0 alert alert-warning alert-dismissible">
                    <strong>Attention !</strong><br/>  {!! session()->get('warning') !!}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
                @endif
                @if (session()->has('message'))
                <div class="rounded-0 alert alert-success alert-dismissible">
                    <strong>Super !</strong><br/>  {!! session()->get('message') !!}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
                @endif
                @if (session()->has('info'))
                <div class="rounded-0 alert alert-primary alert-dismissible">
                    <strong>Information !</strong><br/>  {!! session()->get('info') !!}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
