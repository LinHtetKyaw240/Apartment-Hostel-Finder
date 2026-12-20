let openModal = (id) => document.getElementById(id).classList.remove("hidden");

let closeModal = (id) => document.getElementById(id).classList.add("hidden");

let toggleMenu = () => {
    let menu = document.getElementById("mobileMenu");
    menu.classList.toggle("hidden");
    document.getElementById("menuIcon").className = menu.classList.contains("hidden") ? "fa-solid fa-bars" : "fa-solid fa-xmark";
};

let toggleUserMenu = () => document.getElementById("userMenu").classList.toggle("hidden");

let toggleSidebar = () => {
    document.getElementById("sidebar").classList.toggle("open");
    document.getElementById("sidebarOverlay").classList.toggle("hidden");
};

let toggleFilters = () => document.getElementById("filterPanel").classList.toggle("hidden");

let toggleBox = (showId, hideId) => {
    document.getElementById(showId).classList.remove("hidden");
    if (hideId) document.getElementById(hideId).classList.add("hidden");
};

let togglePassword = (id, button) => {
    let input = document.getElementById(id);
    input.type = input.type == "password" ? "text" : "password";
    button.innerHTML = `<i class="fa-regular fa-eye${input.type == "password" ? "" : "-slash"}"></i>`;
};

let pickRole = (button, role) => {
    document.querySelectorAll(".role-option").forEach((b) => {
        b.classList.toggle("selected", b == button);
        b.setAttribute("aria-checked", b == button);
    });
    let link = document.getElementById("continueBtn");
    link.href = button.dataset.link;
    link.textContent = role == "student" ? "Continue as a student" : "Continue as a property owner";
};

let pickDate = (button) => {
    document.querySelectorAll(".cal-cell.cal-selected").forEach((cell) => cell.classList.remove("cal-selected"));
    button.classList.add("cal-selected");
    document.getElementById("bookingDate").value = button.dataset.date;
    document.getElementById("selectedDate").textContent = "Selected: " + button.dataset.label;
};

let countText = (textarea, counterId) => {
    document.getElementById(counterId).textContent = textarea.value.length + " / " + textarea.maxLength;
};

let ratingChanged = () => {
    let labels = ["", "Poor", "Fair", "Good", "Very good", "Excellent"];
    let value = document.querySelector("[name=rating]:checked").value;
    document.getElementById("ratingLabel").textContent = value + " out of 5 · " + labels[value];
};

let checkFiles = (input, maxMb, types) => {
    let problems = [...input.files].filter((f) => !types.includes(f.type) || f.size > maxMb * 1024 * 1024).map((f) => `"${f.name}" must be ${types.includes("application/pdf") ? "a JPG, PNG or PDF" : "a JPG or PNG"} file up to ${maxMb} MB.`);
    if (problems.length) {
        input.value = "";
        showToast(problems.join("<br>"));
        return false;
    }
    return true;
};

let showFileNames = (input, targetId) => {
    document.getElementById(targetId).innerHTML = [...input.files].map((f) => `<span class="chip"><i class="fa-regular fa-image"></i> ${f.name.replace(/[<>&"]/g, "")}</span>`).join(" ");
};

let dropFiles = (event, inputId) => {
    event.preventDefault();
    event.currentTarget.classList.remove("over");
    let input = document.getElementById(inputId);
    input.files = event.dataTransfer.files;
    input.dispatchEvent(new Event("change"));
};

let previewImage = (input, targetId) => {
    let file = input.files[0];
    document.getElementById(targetId).innerHTML = file ? `<img src="${URL.createObjectURL(file)}" alt="Preview of your file" class="mt-3 max-h-56 rounded-xl border border-gray-200">` : "";
};

let autoFilter = (form) => {
    if (window.innerWidth >= 1024) form.submit();
};

let showToast = (message) => {
    let toast = document.createElement("div");
    toast.className = "toast";
    toast.innerHTML = message;
    document.getElementById("toastBox").appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
};

document.addEventListener("submit", (event) => {
    let form = event.target;
    if (!form.dataset.confirm || form.dataset.confirmed) return;
    event.preventDefault();
    document.getElementById("confirmTitle").textContent = form.dataset.confirm;
    document.getElementById("confirmText").textContent = form.dataset.confirmText || "";
    let okButton = document.getElementById("confirmOk");
    okButton.textContent = form.dataset.confirmButton || "Confirm";
    okButton.onclick = () => {
        form.dataset.confirmed = "yes";
        closeModal("confirmModal");
        form.submit();
    };
    openModal("confirmModal");
});

document.addEventListener("keydown", (event) => {
    if (event.key == "Escape") document.querySelectorAll(".modal").forEach((m) => m.classList.add("hidden"));
});

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("#toastBox .toast").forEach((toast) => setTimeout(() => toast.remove(), 4500));
});
