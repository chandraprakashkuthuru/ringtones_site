
function changeText(t, i, n) {
   buttonId = document.getElementById(t), buttonId.textContent = i, setTimeout(function () {
      document.getElementById(t).textContent = n
   }, 3e3)
}
window.jQuery, $(function () {
   if (window.location.hash && "#_=_" == window.location.hash)
      if (window.history && history.pushState) window.history.pushState("", document.title, window.location.pathname);
      else {
         var t = {
            top: document.body.scrollTop,
            left: document.body.scrollLeft
         };
         window.location.hash = "", document.body.scrollTop = t.top, document.body.scrollLeft = t.left
      } $(".content").on("mouseover", function () {}), $template = '<div class="m"><div class="col-sm-6 item" data-id="%ID%" data-hash="%HASH%"><div class="rohit"><div class="button dark player loader" duration="%DURATION%"> <svg class="icon icon-play"> <use xlink:href="#icon-play"></use> </svg> </div> </div> ';
   let i, n = document.createElement("audio");
   n.addEventListener("ended", function () {
      $(".player").html('<svg class="icon icon-play"><use xlink:href="#icon-play"></use></svg>'), $(".player").css("--rotation", "45deg"), $(".player").css("--transition", "initial")
   }), n.addEventListener("loadeddata", function () {
      $("div[data-id='" + i + "']").find(".player").html('<svg class="icon icon-stop"><use xlink:href="#icon-stop"></use></svg>'), $("div[data-id='" + i + "']").find(".player").css("--rotation", "315deg"), $("div[data-id='" + i + "']").find(".player").css("--transition", "all " + $("div[data-id='" + i + "']").find(".player").attr("duration") + "s")
   }), $("#widget, .type-post").on("click", ".player", function () {
      $(this).find("svg").hasClass("icon-play") ? (n.setAttribute("src", "" + $(this).parent().parent().attr("data-hash")), i = $(this).parent().parent().attr("data-id"), n.currentTime = 0, $(".player").css("--rotation", "45deg"), $(".player").css("--transition", "initial"), $(".player").html('<svg class="icon icon-play"><use xlink:href="#icon-play"></use></svg>'), $(this).html('<svg class="icon spin"><use xlink:href="#icon-spinner"></use></svg>'), n.play()) : ($(".player").css("--rotation", "45deg"), $(".player").css("--transition", "initial"), $(".player").html('<svg class="icon icon-play"><use xlink:href="#icon-play"></use></svg>'), n.pause(), n.currentTime = 0)
   }), String.prototype.capitalize = function () {
      return this.replace(/(^|\s)([a-z])/g, function (t, i, n) {
         return i + n.toUpperCase()
      })
   }
}), $(".hide").hide(), $(".service-chooser").click(function () {
   var t = $(this).attr("id");
   $("#" + t + "-list").show()
});


$("body").on("click", ".share-button", function (e) {
      var t = $(this).data("share-url"),
         n = $(this).data("share-title");
      navigator.share ? navigator.share({
         title: n,
         url: decodeURIComponent(t)
      }).then(function () {}) : ($("body").toggleClass("modal-open"), $("#share-modal").html(share_modal.replace(/SHAREURL/g, t)), $("#share-modal").toggleClass("open"))
   }),

   $("body").on("click", ".c_share", function (e) {
      var t = $(this).data("share-url"),
         n = $(this).data("share-title");
      navigator.share ? navigator.share({
         title: n,
         url: decodeURIComponent(t)
      }).then(function () {}) : ($("body").toggleClass("modal-open"), $("#share-modal").html(share_modal.replace(/SHAREURL/g, t)), $("#share-modal").toggleClass("open"))
   }), $("body").on("click", ".download-button", function () {
      $(this).closest(".type-post").find(".meta")[0].click()
   })


function codeHap_INFO_Function() {
   var x = document.getElementById("info-codehap");
   if (x.style.display === "block") {
      x.style.display = "none";
   } else {
      x.style.display = "block";
   }
}


function codeHap_POST_Function() {
   var x = document.getElementById("codehapPost");
   if (x.style.display === "block") {
      x.style.display = "none";
   } else {
      x.style.display = "block";
   }
}


$(document).ready(function () {
   setTimeout(function () {

      $('a[href]#no-link').each(function () {
         var href = this.href;

         $(this).removeAttr('href').css('cursor', 'pointer').click(function () {
            if (href.toLowerCase().indexOf("#") >= 0) {

            } else {
               //window.open(href, '_top');
               window.location.href = href;
            }
         });
      });

   }, 500);
});




 
function openNav() {
  document.getElementById("mySidenav").style.display = "block";
}

 
function closeNav() {
  document.getElementById("mySidenav").style.display = "none";
}