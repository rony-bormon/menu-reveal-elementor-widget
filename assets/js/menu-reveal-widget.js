(function ($) {
  "use strict";

  function initWidget($scope) {
    var root = $scope.hasClass("RB-widget") ? $scope[0] : $scope.find(".RB-widget").get(0);

    if (!root || root.dataset.RBInitialized === "true" || typeof gsap === "undefined") {
      return;
    }

    var menu = root.querySelector(".RB-menu");
    var pages = root.querySelectorAll(".RB-menu__page-link");
    var info = root.querySelectorAll(".RB-menu__location span, .RB-menu__social-link");
    var title = root.querySelectorAll(".RB-menu__title h2");
    var media = root.querySelector(".RB-menu__media");
    var button = root.querySelector(".RB-nav__button");
    var buttonText = root.querySelector(".RB-nav__button-text");
    var openText = root.dataset.openText || "Menu";
    var closeText = root.dataset.closeText || "Close";
    var scrollKeys = ["ArrowUp", "ArrowDown", "PageUp", "PageDown", "Home", "End", " ", "Spacebar"];
    var clipPath = {
      init: "inset(0% 0% 0% 0%)",
      bottom: "inset(100% 0% 0% 0%)",
      top: "inset(0% 0% 100% 0%)"
    };
    var isEnabled = false;

    if (!menu || !button || !buttonText) {
      return;
    }

    root.dataset.RBInitialized = "true";

    var tlMenu = gsap.timeline({
      paused: true,
      defaults: { duration: 1.6, ease: "expo.inOut" }
    });

    gsap.set(menu, { pointerEvents: "none", clipPath: clipPath.bottom });
    gsap.set(pages, { yPercent: 200, autoAlpha: 0 });
    gsap.set(info, { yPercent: 100, autoAlpha: 0 });
    gsap.set(title, { yPercent: 100, rotateY: 20, scale: 0.2 });

    if (media) {
      gsap.set(media, { clipPath: clipPath.top });
    }

    tlMenu
      .to(
        pages,
        {
          yPercent: 0,
          autoAlpha: 1,
          stagger: 0.032
        },
        0.24
      )
      .to(
        info,
        {
          yPercent: 0,
          autoAlpha: 1,
          stagger: 0.032
        },
        0.24
      )
      .to(
        title,
        {
          yPercent: 0,
          rotateY: 0,
          scale: 1,
          stagger: 0.032
        },
        0
      );

    if (media) {
      tlMenu.to(
        media,
        {
          clipPath: clipPath.init
        },
        0
      );
    }

    function resetAnimatedItems() {
      gsap.set(pages, { yPercent: 200, autoAlpha: 0 });
      gsap.set(info, { yPercent: 100, autoAlpha: 0 });
      gsap.set(title, { yPercent: 100, rotateY: 20, scale: 0.2 });

      if (media) {
        gsap.set(media, { clipPath: clipPath.top });
      }
    }

    function preventScroll(event) {
      event.preventDefault();
    }

    function preventScrollKeys(event) {
      if (scrollKeys.indexOf(event.key) !== -1) {
        event.preventDefault();
      }
    }

    function disablePageScroll() {
      window.addEventListener("wheel", preventScroll, { passive: false });
      window.addEventListener("touchmove", preventScroll, { passive: false });
      window.addEventListener("keydown", preventScrollKeys, { passive: false });
    }

    function enablePageScroll() {
      window.removeEventListener("wheel", preventScroll, { passive: false });
      window.removeEventListener("touchmove", preventScroll, { passive: false });
      window.removeEventListener("keydown", preventScrollKeys, { passive: false });
    }

    function openMenu() {
      resetAnimatedItems();
      tlMenu.pause(0);
      gsap.killTweensOf(menu);
      disablePageScroll();
      gsap.set(menu, {
        pointerEvents: "auto",
        clipPath: clipPath.bottom
      });
      gsap.to(menu, {
        duration: 1.2,
        clipPath: clipPath.init,
        ease: "expo.inOut"
      });
      tlMenu.restart();
      button.setAttribute("aria-expanded", "true");
      menu.setAttribute("aria-hidden", "false");
      swapButtonText(closeText);
      isEnabled = true;
    }

    function closeMenu() {
      gsap.killTweensOf(menu);
      gsap.to(menu, {
        duration: 0.8,
        clipPath: clipPath.top,
        ease: "expo.inOut",
        onComplete: function () {
          enablePageScroll();
          gsap.set(menu, { pointerEvents: "none", clipPath: clipPath.bottom });
          tlMenu.pause(0);
          resetAnimatedItems();
        }
      });
      button.setAttribute("aria-expanded", "false");
      menu.setAttribute("aria-hidden", "true");
      swapButtonText(openText);
      isEnabled = false;
    }

    button.addEventListener("click", function () {
      if (isEnabled) {
        closeMenu();
        return;
      }

      openMenu();
    });

    menu.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        if (isEnabled) {
          closeMenu();
        }
      });
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && isEnabled) {
        closeMenu();
      }
    });

    function swapButtonText(text) {
      gsap.timeline()
        .to(button, {
          duration: 0.3,
          autoAlpha: 0,
          pointerEvents: "none",
          onComplete: function () {
            buttonText.textContent = text;
          }
        })
        .to(button, {
          duration: 0.3,
          autoAlpha: 1,
          pointerEvents: "auto"
        });
    }
  }

  $(window).on("elementor/frontend/init", function () {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      elementorFrontend.hooks.addAction("frontend/element_ready/rb_offcanvas.default", initWidget);
    }
  });

  $(function () {
    $(".RB-widget").each(function () {
      initWidget($(this));
    });
  });
})(jQuery);

