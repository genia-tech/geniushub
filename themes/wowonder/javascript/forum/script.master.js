// +------------------------------------------------------------------------+
// | @author Steves Tavares
// | @author_url 1:https://comunidade.geniushub.dev
// | @author_url 2: https://clickgd.com
// | @author_email: stevesat@gmail.com   
// +------------------------------------------------------------------------+
// | GeniusHub - Plataforma de Rede Social
// | Copyright (c) 2017 WoWonder. All rights reserved.
// +------------------------------------------------------------------------+

$(document).ready(function(){

      $(document).on("click",".show-forums",function(){
          $("div[data-slide=" +  $(this).attr("id")+"]").slideToggle("slow");
      });


      

 });
