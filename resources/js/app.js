import "./bootstrap";
import Alpine from "alpinejs";
import Swal from "sweetalert2";
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";

// Inisialisasi untuk elemen dengan class `.datepicker`
document.addEventListener("DOMContentLoaded", () => {
    flatpickr(".datepicker", {
        dateFormat: "Y-m-d", // Format tanggal (opsional)
    });
});

window.Alpine = Alpine;
window.Swal = Swal;

Alpine.start();
