(function (cash) {
    "use strict";

    // Mobile Menu
    cash("#mobile-menu-toggler").on("click", function () {
        var mobileMenu = cash(".mobile-menu").find("ul").first();
        if (mobileMenu.css("display") === "none") {
            mobileMenu.show();
        } else {
            mobileMenu.hide();
        }
    });

    cash(".mobile-menu")
        .find(".menu")
        .on("click", function () {
            if (cash(this).parent().find("ul").length) {
                var subMenu = cash(this).parent().find("ul").first();
                var subIcon = cash(this).find(".menu__sub-icon");

                if (subMenu.css("display") !== "none") {
                    subIcon.removeClass("menu__sub-icon--active");
                    subMenu.hide();
                    subMenu.removeClass("menu__sub-open");
                } else {
                    subIcon.addClass("menu__sub-icon--active");
                    subMenu.show();
                    subMenu.addClass("menu__sub-open");
                }
            }
        });
})(cash);
