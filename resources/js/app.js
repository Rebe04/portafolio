import "./bootstrap";

import Alpine from "alpinejs";
import { CodeBlock } from "@ckeditor/ckeditor5-code-block";

window.Alpine = Alpine;

Alpine.start();

document.getElementById("btn_open").addEventListener("click", open_close_menu);

//Evento Click

var side_menu = document.getElementById("menu_side");
var btn_open = document.getElementById("btn_open");
var body = document.getElementById("body");

function open_close_menu() {
    body.classList.toggle("body_move");
    side_menu.classList.toggle("menu_side_move");
}

if (window.innerWidth < 760) {
    body.classList.add("body_move");
    side_menu.classList.add("menu_side_move");
}

window.addEventListener("resize", function () {
    if (window.innerWidth > 760) {
        body.classList.remove("body_move");
        side_menu.classList.remove("menu_side_move");
    }
    if (window.innerWidth < 760) {
        body.classList.add("body_move");
        side_menu.classList.add("menu_side_move");
    }
});
