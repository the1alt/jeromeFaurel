@extends('layout')

@section('content')
  <div class="flex-center position-ref full-height">
      <div class="bg-welcome" style="background-image:url(assets/img/logos/bg.jpg);">
      </div>
      <div class="container-fluid">
        <div class="row welcome" >
          <div class="col-md-6 logo-block text-right">
            <img src="assets/img/logos/logo.jpg" alt="Jérôme FAUREL logo" id="welcome-logo">
          </div>
          <div class="col-md-6 col-sm-6 titre-block">
            <h1 class="text-left">POST-PRODUCTION SON</h1>
            <h2 class="text-left">Sound design, Montage son,</h2>
            <h2 class="text-left">Enregistrement et Mixage</h2>
            <h2 class="text-left">Cinéma et Télévision</h2>
          </div>
        </div>
      </div>
      <div class="container-fluid ">
        <div class="row actu welcome">
        <p class="subtitle fancy">
	<span>Actu</span></p>
          <div class="actu-block">
            <div class="row">
              <div class="col-md-12">
                <div class="carousel slide" >
                  <div class="carousel-inner" role="listbox">
                    @foreach ($projets as $key => $projet)
                    <div class="item @if($key == 0) active @endif" id="observe{{$key}}" >
                      <div class="img-radius captionBox">
                      <a>
                          <img src="{{ $projet->images->url }}" alt="{{ $projet->titre }}" class="img-radius"  style=" max-height: 400px; display:block; margin:0 auto;" >
                          <div class="caption full-caption"><h4>{{$projet->titre}}</h4><p>{!!$projet->description!!} </p></div>
                          <!-- <div class="carousel-caption" style="background:rgba(0,0,0,0.3); padding:5px">
                            <h4>{{ $projet->titre }}</h4>
                          </div> -->
                     </a>
                      </div>
                    </div>
                    @endforeach
                  </div>
                  <!-- <a class="left carousel-control" role="button" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                  </a>
                  <a class="right carousel-control" role="button" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                  </a> -->
                </div>
              </div>
              
            </div>
          </div>
        </div>
      </div>
  </div>
@endsection

<!-- @foreach ($projets as $key => $projet)
                <div class="col-md-4 col-sm-4 col-xs-12 text-center">
                  <div class="captionBox shadow-img img-radius">
                    <a href="/work/{{$projet->categories->link}}" >
                        <img src="{{ $projet->images->url }}" alt="{{ $projet->titre }}" class="img-radius" width="100%">
                        <div class="caption full-caption"><h4>{{$projet->titre}}</h4><p>{!!$projet->description!!} </p></div>
                      <!--<h4>{{ $projet->titre }}</h4>
                      <p>{!! $projet->description !!}</p> -->
                    <!--</a>
                  </div>
                </div>
                <div class="col-md-1 col-sm-1 col-xs-0">
                </div>
              @endforeach
               -->
@section('js')
  @parent

  <script type="text/javascript" charset="utf-8">
    $(document).ready(function(){
        var searchClass = 'active';
      
      var observer = new MutationObserver( 
        function( mutations ) {
            var oldClass;
            mutations.forEach( function( mutation ) {
              var currentClass = mutation.target.className;
              if( mutation.attributeName === 'class' ) {
                  if ( currentClass.indexOf( searchClass ) >= 0 ) {
                    $('.captionBox a').each(function(){
                      var width = $(this).children('img').width();
                      var screenWidth = $(window).width();
		      if(width > screenWidth){
			width=(screenWidth*80/100);
		      } 
                      $(this).find('.caption').width(width-20);
                      $(this).hover(function(){
                        $(this).find('.caption').css("opacity", 1);
                      }, function(){
                        $(this).find('.caption').css("opacity", 0);
                      });
                    });
                  }
              }
            });
      });
      
      var $el = $( '#observe0' );
      observer.observe( $el[0],  {
        attributes: true
      });

      $('.captionBox a').each(function(){
        var width = $(this).children('img').width();
	var screenWidth = $(window).width();
	if(width > screenWidth){width = screenWidth*80/100)}
        $(this).find('.caption').width(width-20);
        $(this).hover(function(){
          $(this).find('.caption').css("opacity", 1);
        }, function(){
          $(this).find('.caption').css("opacity", 0);
        });
      });

    });
  </script>
@endsection
