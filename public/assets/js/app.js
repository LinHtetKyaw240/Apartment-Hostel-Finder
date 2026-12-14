let toIso = (date) => date.getFullYear() + "-" + String(date.getMonth() + 1).padStart(2, "0") + "-" + String(date.getDate()).padStart(2, "0");

let dayFromToday = (days) => {
    let date = new Date();
    date.setDate(date.getDate() + days);
    return toIso(date);
};

let townshipArr = ["Chanayethazan", "Maha Aung Myay", "Aungmyethazan", "Chanmyathazi", "Pyigyitagon", "Amarapura"];

let planArr = [
    { name: "Basic", months: 1, maxListings: 2, maxText: "2 active listings", subtitle: "For owners with one property", features: ["Up to 2 active listings", "Up to 5 photos per listing", "Receive booking requests", "Owner contact shown on listings"] },
    { name: "Standard", months: 3, maxListings: 5, maxText: "5 active listings", subtitle: "The most chosen plan", features: ["Up to 5 active listings", "Up to 8 photos per listing", "Receive booking requests", "Manage booking dates"], featured: true },
    { name: "Premium", months: 6, maxListings: 0, maxText: "Unlimited listings", subtitle: "For hostels and larger owners", features: ["Unlimited active listings", "Up to 8 photos per listing", "Receive booking requests", "Manage booking dates"] }
];

let photoCategories = ["Building front", "Room", "Bathroom", "Kitchen", "Common area"];

let proofTypes = ["Property ownership document", "Land or building title document", "Letter of permission from the property owner", "Other official document"];

let demoAccounts = [
    { email: "hninwai@example.com", password: "student123", role: "student", name: "Hnin Wai Phyo", key: "hninwai" },
    { email: "tunlin@example.com", password: "owner123", role: "owner", name: "U Tun Lin", key: "tunlin" },
    { email: "admin@example.com", password: "admin123", role: "admin", name: "System Admin", key: "admin" },
    { email: "zawmin@example.com", password: "student123", role: "student", name: "Zaw Min Htet", key: "zawmin", suspended: true }
];

let makeListing = (id, name, type, township, house, street, rent, availableRooms, totalRooms, gender, furnished, availability, verification, photo, owner, rating, reviewCount, created, near, takenDates, description) => {
    return {
        id, name, type, township, house, street, rent, availableRooms, totalRooms, gender, furnished, availability, verification, photo, owner, rating, reviewCount, created, description,
        reason: "",
        nearUniversities: near,
        takenDates: takenDates,
        photos: ["Building front", "Room", "Room", "Bathroom", "Kitchen"].map((category, i) => ({ category, photo: ((photo + i - 1) % 6) + 1 })),
        proof: { type: "Property ownership document", fileName: "ownership-" + id + ".jpg", status: verification == "Approved" ? "Verified" : "Not checked" }
    };
};

let defaultData = {
    owners: [
        { key: "tunlin", name: "U Tun Lin", phone: "09 450 000 102", email: "tunlin@example.com", verification: "Approved", account: "Active", joined: dayFromToday(-200), reason: "" },
        { key: "khinmar", name: "Daw Khin Mar Aye", phone: "09 450 000 103", email: "khinmaraye@example.com", verification: "Approved", account: "Active", joined: dayFromToday(-240), reason: "" },
        { key: "nilarwin", name: "Daw Nilar Win", phone: "09 450 000 104", email: "nilarwin@example.com", verification: "Pending", account: "Active", joined: dayFromToday(-2), reason: "" }
    ],
    students: [
        { key: "hninwai", name: "Hnin Wai Phyo", email: "hninwai@example.com", phone: "09 450 000 101", gender: "Female", dob: "2006-03-14", joined: dayFromToday(-120), account: "Active" },
        { key: "thiri", name: "Thiri Aung", email: "thiriaung@example.com", phone: "09 450 000 111", gender: "Female", dob: "2005-07-02", joined: dayFromToday(-110), account: "Active" },
        { key: "maythu", name: "May Thu Zar", email: "maythuzar@example.com", phone: "09 450 000 112", gender: "Female", dob: "2006-01-20", joined: dayFromToday(-90), account: "Active" },
        { key: "sumyat", name: "Su Myat Noe", email: "sumyatnoe@example.com", phone: "09 450 000 113", gender: "Female", dob: "2005-11-11", joined: dayFromToday(-150), account: "Active" },
        { key: "kaung", name: "Kaung Myat Thu", email: "kaungmyat@example.com", phone: "09 450 000 114", gender: "Male", dob: "2005-05-30", joined: dayFromToday(-100), account: "Active" },
        { key: "zawmin", name: "Zaw Min Htet", email: "zawmin@example.com", phone: "09 450 000 115", gender: "Male", dob: "2004-09-09", joined: dayFromToday(-140), account: "Suspended" }
    ],
    universities: [
        { id: "um", name: "University of Mandalay", township: "Maha Aung Myay", active: true },
        { id: "umm", name: "University of Medicine, Mandalay", township: "Chanayethazan", active: true },
        { id: "udm", name: "University of Dental Medicine, Mandalay", township: "Chanmyathazi", active: true },
        { id: "mufl", name: "Mandalay University of Foreign Languages", township: "Aungmyethazan", active: true },
        { id: "yu", name: "Yadanabon University", township: "Amarapura", active: true },
        { id: "mtu", name: "Mandalay Technological University", township: "Patheingyi", active: true },
        { id: "ucsm", name: "University of Computer Studies, Mandalay", township: "Patheingyi", active: true }
    ],
    townships: townshipArr.map((name) => ({ name, active: true })),
    listings: [
        makeListing(101, "Golden Lotus Student Hostel", "Hostel", "Chanayethazan", "No. 45", "78th Street, between 30th and 31st Street", 180000, 4, 20, "Female", "Furnished", "Available", "Approved", 1, "tunlin", 4.6, 18, dayFromToday(-180), ["umm", "um"], [dayFromToday(8), dayFromToday(9), dayFromToday(19), dayFromToday(20), dayFromToday(27)], "A female-only hostel ten minutes by bus from the university area. Each room is shared by two students and has beds, desks, a wardrobe and a fan. There is a shared study room, a kitchen on each floor and a laundry area on the roof.\n\nRent includes water and Wi-Fi. Electricity is shared by meter. Gate closes at 10:00 pm."),
        makeListing(102, "Mya Nandar Apartment", "Apartment", "Maha Aung Myay", "No. 12", "62nd Street, between 35th and 36th Street", 350000, 2, 8, "Mixed", "Partly furnished", "Available", "Approved", 2, "khinmar", 4.3, 9, dayFromToday(-200), ["um", "udm"], [], "Two-bedroom apartments on the second and third floors, good for two or three students sharing. Each flat has a small kitchen, a bathroom and a balcony.\n\nBeds and wardrobes are provided. Bring your own desk and fan. Water is included and electricity is by meter."),
        makeListing(103, "Shwe Taung Boys' Hostel", "Hostel", "Aungmyethazan", "No. 8", "19th Street, between 84th and 85th Street", 150000, 6, 24, "Male", "Furnished", "Available", "Approved", 3, "tunlin", 4.1, 22, dayFromToday(-240), ["mufl"], [dayFromToday(10)], "A large male-only hostel with four-person rooms, a common room with a TV and a covered motorbike park.\n\nRent includes water, Wi-Fi and two meals a day. Quiet hours after 10:00 pm."),
        makeListing(104, "Ayeyar Breeze Apartment", "Apartment", "Chanmyathazi", "No. 3", "Theik Pan Road, near 58th Street", 420000, 1, 6, "Mixed", "Furnished", "Available", "Approved", 4, "khinmar", 4.8, 6, dayFromToday(-150), ["udm", "mtu", "ucsm"], [], "Fully furnished one-bedroom apartments in a newer building with a lift and a backup generator.\n\nSuitable for a student who wants a private room. Water, Wi-Fi and cleaning of shared areas are included."),
        makeListing(105, "Padauk Residence Hostel", "Hostel", "Pyigyitagon", "No. 27", "Sagaing Street, between 64th and 65th Street", 120000, 0, 16, "Female", "Unfurnished", "Full", "Approved", 5, "tunlin", 3.9, 11, dayFromToday(-280), ["udm"], [], "A low-cost female hostel with three-person rooms. Rooms are unfurnished, so bring your own bedding and storage.\n\nWater is included. All rooms are currently taken."),
        makeListing(106, "Taungthaman Lakeside Rooms", "Apartment", "Amarapura", "No. 5", "Lake View Road, Taungthaman Ward", 200000, 3, 10, "Mixed", "Partly furnished", "Available", "Approved", 6, "khinmar", 4.4, 7, dayFromToday(-120), ["yu"], [], "Quiet single rooms in a two-storey building near Taungthaman Lake, with a shared kitchen and garden.\n\nBeds and fans are provided. About 25 minutes to the city centre by bus."),
        makeListing(107, "Thiri Mingalar Hostel", "Hostel", "Chanayethazan", "No. 61", "73rd Street, between 28th and 29th Street", 165000, 3, 12, "Female", "Partly furnished", "Available", "Approved", 2, "khinmar", 4.2, 5, dayFromToday(-95), ["umm"], [dayFromToday(12), dayFromToday(13)], "A small family-run hostel for female students with twin rooms and a shared study table on each floor.\n\nWater and Wi-Fi are included."),
        makeListing(108, "Nandawun Student Hostel", "Hostel", "Aungmyethazan", "No. 14", "26th Street, between 80th and 81st Street", 210000, 2, 24, "Mixed", "Furnished", "Available", "Approved", 6, "tunlin", 4.0, 13, dayFromToday(-160), ["mufl", "umm"], [dayFromToday(8), dayFromToday(15)], "Separate male and female floors, furnished twin rooms and a rooftop study area.\n\nWater, Wi-Fi and weekly room cleaning are included."),
        makeListing(109, "Sein Pan Girls' Hostel", "Hostel", "Chanmyathazi", "No. 33", "Sein Pan Road, near 62nd Street", 190000, 5, 20, "Female", "Furnished", "Available", "Approved", 4, "khinmar", 4.5, 16, dayFromToday(-170), ["udm", "mtu", "ucsm"], [], "Furnished twin rooms with desks and wardrobes, a shared kitchen and a security guard at night.\n\nWater and Wi-Fi are included."),
        makeListing(110, "Golden Lotus Annex", "Hostel", "Chanayethazan", "No. 47", "78th Street, between 30th and 31st Street", 160000, 8, 8, "Female", "Furnished", "Available", "Pending", 3, "tunlin", 0, 0, dayFromToday(-1), ["umm", "um"], [], "The new building next to Golden Lotus Student Hostel, with eight twin rooms. Opening next month."),
        makeListing(111, "Mandalar Garden Rooms", "Apartment", "Amarapura", "No. 9", "Myo Pat Road, near Amarapura market", 230000, 4, 4, "Mixed", "Unfurnished", "Available", "Pending", 5, "nilarwin", 0, 0, dayFromToday(-2), ["yu"], [], "Four unfurnished rooms in a garden house. Suitable for students who have their own furniture.")
    ],
    bookings: [
        { id: "B-0143", student: "Thiri Aung", listing: 101, requested: dayFromToday(-6), date: dayFromToday(22), message: "Is there a quiet room on the top floor? I study late.", status: "Pending", response: "" },
        { id: "B-0142", student: "May Thu Zar", listing: 108, requested: dayFromToday(-7), date: dayFromToday(10), message: "Can two friends share one room?", status: "Pending", response: "" },
        { id: "B-0141", student: "Hnin Wai Phyo", listing: 107, requested: dayFromToday(-8), date: dayFromToday(10), message: "I would like a room near the study table if possible.", status: "Pending", response: "" },
        { id: "B-0137", student: "Hnin Wai Phyo", listing: 102, requested: dayFromToday(-21), date: dayFromToday(-8), message: "Looking for a shared flat for next semester.", status: "Approved", response: "Room 3B is ready for you. Please visit before moving in to sign the house rules.", reviewed: false },
        { id: "B-0135", student: "Su Myat Noe", listing: 102, requested: dayFromToday(-22), date: dayFromToday(-8), message: "Looking for a room near the university.", status: "Approved", response: "Welcome. Flat 2A is yours from the booking date.", reviewed: true },
        { id: "B-0131", student: "Kaung Myat Thu", listing: 103, requested: dayFromToday(-26), date: dayFromToday(-22), message: "", status: "Declined", response: "Sorry, the four-person rooms are full until next term." },
        { id: "B-0129", student: "Hnin Wai Phyo", listing: 104, requested: dayFromToday(-26), date: dayFromToday(-22), message: "", status: "Declined", response: "Sorry, the last room was taken by a returning tenant." },
        { id: "B-0128", student: "Hnin Wai Phyo", listing: 106, requested: dayFromToday(-34), date: dayFromToday(-22), message: "", status: "Cancelled", response: "" }
    ],
    reviews: [
        { id: 1, listing: 101, student: "Thiri Aung", rating: 5, title: "Clean and quiet, close to the university bus", comment: "Rooms are cleaned every week and the study room is quiet in the evening. The owner answered my request in two days.", date: dayFromToday(-40), status: "Visible" },
        { id: 2, listing: 101, student: "Su Myat Noe", rating: 4, title: "Good value for Chanayethazan", comment: "Water and electricity are included. Wi-Fi is slow at night but the location makes up for it.", date: dayFromToday(-70), status: "Visible" },
        { id: 3, listing: 102, student: "Su Myat Noe", rating: 5, title: "Bright rooms and a helpful owner", comment: "The flat gets a lot of light and the owner fixed the water heater the same day I asked.", date: dayFromToday(-5), status: "Visible" },
        { id: 4, listing: 105, student: "Zaw Min Htet", rating: 2, title: "Owner never answers the phone!!!", comment: "Tried calling many times.", date: dayFromToday(-12), status: "Hidden" },
        { id: 5, listing: 103, student: "Kaung Myat Thu", rating: 4, title: "Friendly hostel, good meals", comment: "The meals are simple but filling, and the common room is a good place to meet other students.", date: dayFromToday(-100), status: "Visible" }
    ],
    subscriptions: [
        { id: 2, owner: "nilarwin", plan: "Basic", requested: dayFromToday(-2), start: "", end: "", status: "Pending", payment: "Checking", screenshot: "transfer-nilarwin.jpg", reference: "TXN-000000", reason: "" },
        { id: 3, owner: "khinmar", plan: "Premium", requested: dayFromToday(-90), start: dayFromToday(-85), end: dayFromToday(95), status: "Active", payment: "Paid", screenshot: "transfer-khinmar.jpg", reference: "", reason: "" },
        { id: 4, owner: "tunlin", plan: "Standard", requested: dayFromToday(-90), start: dayFromToday(-86), end: dayFromToday(5), status: "Active", payment: "Paid", screenshot: "transfer-tunlin.jpg", reference: "", reason: "" }
    ],
    backups: [
        { id: 3, date: dayFromToday(0) + " 02:00", type: "Automatic", size: "48.6 MB", status: "Completed" },
        { id: 2, date: dayFromToday(-1) + " 02:00", type: "Automatic", size: "48.1 MB", status: "Completed" },
        { id: 1, date: dayFromToday(-3) + " 16:15", type: "Manual", size: "47.9 MB", status: "Completed" }
    ],
    settings: { backupFrequency: "Daily at 2:00 am", backupKeep: "30 days" },
    favourites: [102, 104, 106],
    nextListingId: 112,
    nextBookingNumber: 144
};

let loadData = () => {
    let saved = localStorage.getItem("hfData");
    if (saved == null) {
        localStorage.setItem("hfData", JSON.stringify(defaultData));
        return JSON.parse(JSON.stringify(defaultData));
    }
    return JSON.parse(saved);
};

let appData = loadData();

let saveData = () => {
    localStorage.setItem("hfData", JSON.stringify(appData));
};

let resetData = () => {
    localStorage.removeItem("hfData");
    location.reload();
};

let monthShort = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
let monthLong = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

let refreshPage = null;

let onDatePicked = null;

let rootPath = document.currentScript.src.replace(/public\/assets\/js\/app\.js.*$/, "");

let url = (path) => rootPath + path;

let getParam = (name) => new URLSearchParams(location.search).get(name);

let todayIso = () => toIso(new Date());

let formatKs = (amount) => Number(amount).toLocaleString("en-US") + " Ks";

let formatDate = (iso, long) => {
    if (!iso) return "—";
    let [y, m, d] = iso.slice(0, 10).split("-").map(Number);
    return d + " " + (long ? monthLong[m - 1] : monthShort[m - 1]) + " " + y;
};

let escapeHtml = (text) => String(text ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

let initials = (name) => name.split(" ").filter((w) => !["U", "Daw"].includes(w)).map((w) => w[0]).join("").slice(0, 2).toUpperCase();

let genderLabel = (g) => ({ Female: "Female only", Male: "Male only", Mixed: "Mixed" }[g]);

let genderIcon = (g) => ({ Female: "fa-venus", Male: "fa-mars", Mixed: "fa-venus-mars" }[g]);

let statusBadge = (status, text) => {
    let tone = "neutral";
    if (["Pending", "Checking", "Not checked"].includes(status)) tone = "pending";
    if (["Approved", "Active", "Paid", "Visible", "Available", "Completed", "Verified", "Booked"].includes(status)) tone = "success";
    if (["Declined", "Rejected", "Suspended", "Full", "Taken", "Missing"].includes(status)) tone = "danger";
    let label = text || (status == "Checking" ? "Screenshot sent" : status);
    return `<span class="badge badge-${tone}">${label}</span>`;
};

let listingById = (id) => appData.listings.find((l) => l.id == id);

let ownerByKey = (key) => appData.owners.find((o) => o.key == key);

let ownerOf = (listing) => ownerByKey(listing.owner);

let studentByName = (name) => appData.students.find((s) => s.name == name) || { phone: "—", email: "—" };

let universityById = (id) => appData.universities.find((u) => u.id == id);

let activeUniversities = () => appData.universities.filter((u) => u.active);

let activeTownships = () => appData.townships.filter((t) => t.active).map((t) => t.name);

let isPublic = (l) => l.verification == "Approved" && l.availability != "Unavailable" && ownerOf(l).verification == "Approved";

let photoBox = (listing, cls = "h-48", iconSize = "") => {
    let main = listing.photos && listing.photos[0];
    if (main && main.img) return `<div class="photo ${cls}"><img src="${main.img}" alt="Photo of ${escapeHtml(listing.name)}"></div>`;
    return `<div class="photo ph-${listing.photo} ${cls} ${iconSize}" role="img" aria-label="Photo of ${escapeHtml(listing.name)}"><i class="fa-solid fa-building"></i></div>`;
};

let thumbBox = (listing) => photoBox(listing, "w-12 h-12 rounded-lg shrink-0", "!text-base");

let ratingText = (listing) => listing.reviewCount ? `<span class="text-sm font-semibold whitespace-nowrap"><i class="fa-solid fa-star text-amber-500"></i> ${listing.rating.toFixed(1)} <span class="text-gray-500 font-normal">(${listing.reviewCount})</span></span>` : `<span class="text-sm text-gray-500">New</span>`;

let starRow = (rating) => {
    let stars = "";
    for (let i = 1; i <= 5; i++) stars += `<i class="fa-${i <= Math.round(rating) ? "solid" : "regular"} fa-star"></i>`;
    return `<span class="text-amber-500 text-sm whitespace-nowrap" aria-label="${rating} out of 5 stars">${stars}</span>`;
};

let listingCard = (listing, universityId) => {
    let user = getUser();
    let showHeart = !user || user.role == "student";
    let saved = user && user.role == "student" && appData.favourites.includes(listing.id);
    let rooms = listing.availableRooms ? `<span><i class="fa-solid fa-door-open"></i> ${listing.availableRooms} of ${listing.totalRooms} rooms free</span>` : `<span class="text-red-700 font-semibold"><i class="fa-solid fa-door-closed"></i> Full</span>`;
    let uni = universityId && universityById(universityId);
    return `<article class="bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition relative">
        <span class="type-badge ${listing.type.toLowerCase()}">${listing.type}</span>
        ${showHeart ? `<button onclick="toggleFavourite(${listing.id})" class="absolute top-3 right-3 z-10 w-10 h-10 rounded-full bg-white shadow grid place-items-center ${saved ? "text-cyan-800" : "text-gray-500"} hover:text-cyan-800" aria-label="${saved ? "Remove from" : "Save to"} favourites"><i class="fa-${saved ? "solid" : "regular"} fa-heart"></i></button>` : ""}
        <a href="${url("src/views/listings/details.html?id=" + listing.id)}">${photoBox(listing)}</a>
        <div class="p-4">
            <div class="flex justify-between items-start gap-2"><h3 class="font-bold text-lg leading-snug"><a href="${url("src/views/listings/details.html?id=" + listing.id)}" class="hover:text-cyan-800">${escapeHtml(listing.name)}</a></h3>${ratingText(listing)}</div>
            <p class="text-sm text-gray-500 mt-1"><i class="fa-solid fa-location-dot"></i> ${listing.township}, Mandalay</p>
            ${uni ? `<p class="text-sm text-cyan-800 font-semibold mt-1"><i class="fa-solid fa-graduation-cap"></i> Near ${escapeHtml(uni.name)}</p>` : ""}
            <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-gray-600 mt-3">${rooms}<span><i class="fa-solid ${genderIcon(listing.gender)}"></i> ${genderLabel(listing.gender)}</span></div>
            <p class="mt-3 text-xl font-extrabold">${formatKs(listing.rent)} <span class="text-sm font-normal text-gray-500">/ month</span></p>
        </div>
    </article>`;
};

let emptyState = (icon, title, text, button = "") => `<div class="text-center py-12 px-4 bg-white border border-dashed border-gray-300 rounded-2xl">
    <span class="w-16 h-16 rounded-full bg-cyan-50 text-cyan-800 text-2xl grid place-items-center mx-auto"><i class="fa-solid ${icon}"></i></span>
    <h2 class="text-lg font-bold mt-4">${title}</h2><p class="text-gray-500 mt-1 mb-4">${text}</p>${button}</div>`;

let tableCard = (title, headers, rows, tools = "") => `<div class="table-card">
    <div class="card-head"><h2>${title}</h2><div class="flex flex-wrap gap-2">${tools}</div></div>
    <div class="overflow-x-auto"><table class="data-table"><thead><tr>${headers.map((h) => `<th${h == "Actions" ? ' class="text-right"' : ""}>${h}</th>`).join("")}</tr></thead>
    <tbody>${rows || `<tr><td colspan="${headers.length}" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr>`}</tbody></table></div></div>`;

let planCards = (buttonFor) => planArr.map((plan) => `<div class="bg-white rounded-2xl p-6 flex flex-col border-2 ${plan.featured ? "border-cyan-800 shadow-lg" : "border-gray-200"}">
    ${plan.featured ? '<span class="self-start text-xs font-bold bg-cyan-800 text-white rounded-full px-3 py-1 mb-3">Most popular</span>' : ""}
    <h3 class="text-2xl font-bold">${plan.name}</h3><p class="text-gray-500">${plan.subtitle}</p>
    <p class="text-3xl font-extrabold mt-4">X,XXX Ks</p><p class="text-sm text-gray-500">for ${plan.months} ${plan.months == 1 ? "month" : "months"} · placeholder price</p>
    <ul class="space-y-2 my-6 text-sm">${plan.features.map((f) => `<li><i class="fa-solid fa-circle-check text-green-700"></i> ${f}</li>`).join("")}</ul>
    ${buttonFor(plan)}</div>`).join("");

let showToast = (message) => {
    let toast = document.createElement("div");
    toast.className = "toast";
    toast.innerHTML = message;
    document.getElementById("toastBox").appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
};

let openModal = (id) => document.getElementById(id).classList.remove("hidden");

let closeModal = (id) => document.getElementById(id).classList.add("hidden");

let confirmBox = (title, text, okText, onConfirm) => {
    document.getElementById("confirmTitle").textContent = title;
    document.getElementById("confirmText").textContent = text;
    let okButton = document.getElementById("confirmOk");
    okButton.textContent = okText;
    okButton.onclick = () => {
        closeModal("confirmModal");
        onConfirm();
    };
    openModal("confirmModal");
};

let getUser = () => JSON.parse(localStorage.getItem("currentUser"));

let dashboardFor = (role) => url({ student: "src/views/student/dashboard.html", owner: "src/views/owner/dashboard.html", admin: "src/views/admin/dashboard.html" }[role] || "public/index.html");

let goToLogin = (message) => {
    sessionStorage.setItem("loginNote", message || "Please log in to continue.");
    location.href = url("src/auth/login.html?next=" + encodeURIComponent(location.pathname + location.search));
};

let logoutUser = () => {
    localStorage.removeItem("currentUser");
    location.href = url("public/index.html");
};

let startPage = (role) => {
    let user = getUser();
    if (role && (!user || user.role != role)) {
        if (!user) goToLogin();
        else location.href = dashboardFor(user.role);
        return false;
    }
    if (document.getElementById("sidebar")) renderPortal(user);
    else renderNavbar(user);
    let flash = sessionStorage.getItem("flash");
    if (flash) {
        sessionStorage.removeItem("flash");
        showToast(`<i class="fa-solid fa-circle-check"></i> ${flash}`);
    }
    return true;
};

let renderNavbar = (user) => {
    let group = !user ? "guest" : user.role == "student" ? "student" : "staff";
    document.querySelectorAll("[data-show]").forEach((el) => {
        if (el.dataset.show.split(" ").includes(group)) el.classList.remove("hidden");
    });
    if (user && user.role == "student") {
        document.getElementById("navAvatar").textContent = initials(user.name);
        document.getElementById("navName").textContent = user.name.split(" ").slice(0, 2).join(" ");
    }
    if (user && user.role != "student") {
        document.getElementById("dashLink").href = dashboardFor(user.role);
        document.getElementById("dashLinkMobile").href = dashboardFor(user.role);
    }
};

let renderPortal = (user) => {
    let short = initials(user.name);
    document.getElementById("sideAvatar").textContent = short;
    document.getElementById("topAvatar").textContent = short;
    document.getElementById("sideName").textContent = user.name;
    document.getElementById("sideRole").textContent = user.role == "owner" ? "Property owner" : "Administrator";
    let counts = {};
    if (user.role == "owner") {
        counts.badgeRequests = appData.bookings.filter((b) => listingById(b.listing)?.owner == user.key && b.status == "Pending").length;
    } else {
        counts.badgeListings = appData.listings.filter((l) => l.verification == "Pending").length;
        counts.badgeSubs = appData.subscriptions.filter((s) => s.status == "Pending").length;
    }
    let total = 0;
    Object.entries(counts).forEach(([id, count]) => {
        total += count;
        let badge = document.getElementById(id);
        badge.textContent = count;
        badge.classList.toggle("hidden", count == 0);
    });
    let bell = document.getElementById("bellCount");
    bell.textContent = total;
    bell.classList.toggle("hidden", total == 0);
};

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

let toggleFavourite = (id) => {
    let user = getUser();
    if (!user) return goToLogin("Log in with a student account to save places.");
    if (user.role != "student") return showToast("Only student accounts can save favourites.");
    let listing = listingById(id);
    if (appData.favourites.includes(id)) {
        appData.favourites = appData.favourites.filter((x) => x != id);
        showToast(`Removed "${escapeHtml(listing.name)}" from favourites.`);
    } else {
        appData.favourites.push(id);
        showToast(`<i class="fa-solid fa-heart"></i> Saved "${escapeHtml(listing.name)}" to favourites.`);
    }
    saveData();
    if (refreshPage) refreshPage();
};

let rules = {
    required: (v) => v.trim() ? "" : "This field is required",
    name: (v) => !v.trim() ? "This field is required" : /^[A-Za-z .'-]{1,50}$/.test(v.trim()) ? "" : "Use letters and spaces only",
    email: (v) => !v.trim() ? "Enter your email address" : !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? "Enter a valid email address, for example name@example.com" : "",
    phone: (v) => /^09\d{7,9}$/.test(v.replace(/\s/g, "")) ? "" : "Enter a Myanmar mobile number starting with 09",
    password: (v) => v.length >= 8 && /\d/.test(v) ? "" : "Use at least 8 characters, including a number",
    pastDate: (v) => !v ? "Enter your date of birth" : v >= todayIso() ? "Date of birth must be in the past" : ""
};

let setError = (id, message) => {
    let input = document.getElementById(id);
    let error = document.getElementById(id + "Error");
    if (input && input.classList.contains("input")) input.classList.toggle("is-invalid", !!message);
    if (error) error.innerHTML = message ? `<i class="fa-solid fa-circle-exclamation"></i> ${message}` : "";
    return !message;
};

let validateForm = (checks) => {
    let valid = true;
    let first = null;
    Object.entries(checks).forEach(([id, check]) => {
        let message = check(document.getElementById(id).value);
        if (!setError(id, message)) {
            valid = false;
            first = first || document.getElementById(id);
        }
    });
    if (first) first.focus();
    return valid;
};

let calendarState = { year: 0, month: 0, listingId: 0, mode: "view", selected: "", target: "" };

let dateStatus = (listing, iso) => {
    if (iso <= todayIso()) return "past";
    if (appData.bookings.some((b) => b.listing == listing.id && b.status == "Approved" && b.date == iso)) return "booked";
    if (listing.takenDates.includes(iso)) return "taken";
    return "open";
};

let openCalendar = (target, listingId, mode) => {
    let now = new Date();
    calendarState = { year: now.getFullYear(), month: now.getMonth(), listingId, mode, selected: "", target };
    renderCalendar();
};

let changeMonth = (step) => {
    let date = new Date(calendarState.year, calendarState.month + step, 1);
    calendarState.year = date.getFullYear();
    calendarState.month = date.getMonth();
    renderCalendar();
};

let renderCalendar = () => {
    let { year, month, listingId, mode, selected, target } = calendarState;
    let listing = listingById(listingId);
    let now = new Date();
    let offset = (year - now.getFullYear()) * 12 + month - now.getMonth();
    let firstDay = new Date(year, month, 1).getDay();
    let days = new Date(year, month + 1, 0).getDate();
    let cells = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"].map((d) => `<span class="cal-dow">${d}</span>`).join("");
    for (let i = 0; i < firstDay; i++) cells += "<span></span>";
    for (let d = 1; d <= days; d++) {
        let iso = year + "-" + String(month + 1).padStart(2, "0") + "-" + String(d).padStart(2, "0");
        let status = dateStatus(listing, iso);
        let shown = status == "booked" && mode != "owner" ? "taken" : status;
        let clickable = (mode == "pick" && status == "open") || (mode == "owner" && (status == "open" || status == "taken"));
        let note = shown == "taken" ? "<small>Taken</small>" : shown == "booked" ? "<small>Booked</small>" : "";
        cells += `<button type="button" class="cal-cell cal-${shown} ${iso == selected ? "cal-selected" : ""}" ${clickable ? `onclick="calendarClick('${iso}')"` : "disabled"} aria-label="${formatDate(iso, true)}, ${shown == "open" ? "available" : shown}"><span>${d}</span>${note}</button>`;
    }
    let legend = `<span><i class="cal-key cal-open"></i>Available</span><span><i class="cal-key cal-taken"></i>Taken${mode == "owner" ? " (you marked it)" : ""}</span>`;
    if (mode == "owner") legend += `<span><i class="cal-key cal-booked"></i>Booked (approved request)</span>`;
    if (mode == "pick") legend += `<span><i class="cal-key cal-selected"></i>Your choice</span>`;
    document.getElementById(target).innerHTML = `<div class="flex items-center justify-between mb-3">
        <button type="button" class="btn btn-light btn-sm" onclick="changeMonth(-1)" ${offset <= 0 ? "disabled" : ""} aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button>
        <strong>${monthLong[month]} ${year}</strong>
        <button type="button" class="btn btn-light btn-sm" onclick="changeMonth(1)" ${offset >= 5 ? "disabled" : ""} aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button></div>
        <div class="cal-grid">${cells}</div>
        <div class="flex flex-wrap gap-4 text-sm text-gray-500 mt-3">${legend}</div>`;
};

let calendarClick = (iso) => {
    if (calendarState.mode == "pick") {
        calendarState.selected = iso;
        renderCalendar();
        if (onDatePicked) onDatePicked(iso);
    }
    if (calendarState.mode == "owner") toggleTakenDate(iso);
};

let sampleDocument = (title, lines, stamp) => {
    let rows = lines.map((t, i) => `<text x="40" y="${150 + i * 34}" font-size="18" fill="#4a5563">${escapeHtml(t)}</text>`).join("");
    let svg = `<svg xmlns="http://www.w3.org/2000/svg" width="600" height="420" viewBox="0 0 600 420"><rect width="600" height="420" fill="#f5f7f9"/><rect x="20" y="20" width="560" height="380" rx="12" fill="#fff" stroke="#dde2e7"/><text x="40" y="80" font-size="26" font-weight="700" fill="#1b2530">${title}</text><text x="40" y="110" font-size="14" fill="#6b7684">SAMPLE FILE</text>${rows}<rect x="400" y="300" width="150" height="60" rx="8" fill="none" stroke="#1e6b3a" stroke-width="3"/><text x="475" y="338" font-size="18" font-weight="700" fill="#1e6b3a" text-anchor="middle">${stamp}</text></svg>`;
    return "data:image/svg+xml;charset=utf-8," + encodeURIComponent(svg);
};

let viewFile = (title, imageSrc, infoHtml = "", footerHtml = "") => {
    document.getElementById("fileTitle").textContent = title;
    document.getElementById("fileBody").innerHTML = infoHtml + (imageSrc ? `<img src="${imageSrc}" alt="${escapeHtml(title)}" class="block mx-auto max-h-[55vh] rounded-xl border border-gray-200">` : "");
    document.getElementById("fileFooter").innerHTML = footerHtml || `<button onclick="closeModal('fileModal')" class="btn btn-light">Close</button>`;
    openModal("fileModal");
};

let changePassword = (event) => {
    event.preventDefault();
    let valid = validateForm({
        currentPassword: (v) => v ? "" : "Enter your current password",
        newPassword: rules.password,
        confirmPassword: (v) => !v ? "Confirm your new password" : v != document.getElementById("newPassword").value ? "Passwords do not match" : ""
    });
    if (!valid) return;
    event.target.reset();
    showToast(`<i class="fa-solid fa-circle-check"></i> Password updated.`);
};

let previewProfilePhoto = (input) => {
    let file = input.files[0];
    if (!file) return;
    if (!/^image\/(jpeg|png)$/.test(file.type) || file.size > 2 * 1024 * 1024) {
        input.value = "";
        return showToast("Choose a JPG or PNG photo up to 2 MB.");
    }
    document.getElementById("profileAvatar").innerHTML = `<img src="${URL.createObjectURL(file)}" alt="Profile photo" class="w-full h-full rounded-full object-cover">`;
    showToast("Photo ready. It is saved when the backend is connected.");
};

document.addEventListener("keydown", (e) => {
    if (e.key == "Escape") document.querySelectorAll(".modal").forEach((m) => m.classList.add("hidden"));
});

let universityOptions = (selected, firstText = "Any university") => `<option value="">${firstText}</option>` + activeUniversities().map((u) => `<option value="${u.id}" ${u.id == selected ? "selected" : ""}>${escapeHtml(u.name)}</option>`).join("");

let loadHome = () => {
    document.getElementById("heroUniversity").innerHTML = universityOptions("");
    document.getElementById("heroTownship").innerHTML = `<option value="">All townships</option>` + activeTownships().map((t) => `<option>${t}</option>`).join("");
    document.getElementById("popularTownships").innerHTML = activeTownships().slice(0, 4).map((t) => `<a href="${url("src/views/listings/search.html?township=" + encodeURIComponent(t))}" class="chip !bg-white/15 !text-white hover:!bg-white/25">${t}</a>`).join("");
    document.getElementById("townshipButtons").innerHTML = activeTownships().map((t) => `<a href="${url("src/views/listings/search.html?township=" + encodeURIComponent(t))}" class="btn btn-light">${t}</a>`).join("");
    refreshPage = loadFeatured;
    loadFeatured();
};

let loadFeatured = () => {
    let featured = appData.listings.filter((l) => isPublic(l) && l.availableRooms > 0).sort((a, b) => b.created.localeCompare(a.created)).slice(0, 6);
    document.getElementById("featuredList").innerHTML = featured.map((l) => listingCard(l)).join("");
};

let heroSearch = (event) => {
    event.preventDefault();
    let params = new URLSearchParams();
    let fields = { keyword: "heroKeyword", university: "heroUniversity", township: "heroTownship", type: "heroType" };
    Object.entries(fields).forEach(([key, id]) => {
        let value = document.getElementById(id).value.trim();
        if (value) params.set(key, value);
    });
    location.href = url("src/views/listings/search.html?" + params.toString());
};

let filters = {};

let defaultFilters = () => ({ keyword: "", university: "", townships: [], type: "Any", min: "", max: "", gender: "Any", furnished: [], availableOnly: false });

let loadSearch = () => {
    filters = defaultFilters();
    filters.keyword = getParam("keyword") || "";
    filters.university = getParam("university") || "";
    filters.type = getParam("type") || "Any";
    if (getParam("township")) filters.townships = [getParam("township")];
    document.getElementById("fTownships").innerHTML = activeTownships().map((t) => `<label class="check"><input type="checkbox" name="fTownship" value="${t}"> ${t}</label>`).join("");
    document.getElementById("fUniversity").innerHTML = universityOptions("");
    refreshPage = drawResults;
    fillFilterForm();
    drawResults();
};

let fillFilterForm = () => {
    document.getElementById("fKeyword").value = filters.keyword;
    document.getElementById("fUniversity").value = filters.university;
    document.getElementById("fMin").value = filters.min;
    document.getElementById("fMax").value = filters.max;
    document.getElementById("fAvailable").checked = filters.availableOnly;
    document.querySelectorAll("[name=fTownship]").forEach((c) => c.checked = filters.townships.includes(c.value));
    document.querySelectorAll("[name=fFurnished]").forEach((c) => c.checked = filters.furnished.includes(c.value));
    document.querySelector(`[name=fType][value="${filters.type}"]`).checked = true;
    document.querySelector(`[name=fGender][value="${filters.gender}"]`).checked = true;
};

let readFilterForm = () => {
    filters.keyword = document.getElementById("fKeyword").value.trim();
    filters.university = document.getElementById("fUniversity").value;
    filters.min = document.getElementById("fMin").value.replace(/\D/g, "");
    filters.max = document.getElementById("fMax").value.replace(/\D/g, "");
    filters.availableOnly = document.getElementById("fAvailable").checked;
    filters.townships = [...document.querySelectorAll("[name=fTownship]:checked")].map((c) => c.value);
    filters.furnished = [...document.querySelectorAll("[name=fFurnished]:checked")].map((c) => c.value);
    filters.type = document.querySelector("[name=fType]:checked").value;
    filters.gender = document.querySelector("[name=fGender]:checked").value;
};

let filterChanged = () => {
    if (window.innerWidth < 1024) return;
    readFilterForm();
    drawResults();
};

let applyFilterForm = (event) => {
    event.preventDefault();
    readFilterForm();
    drawResults();
    toggleFilters();
};

let toggleFilters = () => document.getElementById("filterPanel").classList.toggle("hidden");

let clearFilters = () => {
    filters = defaultFilters();
    fillFilterForm();
    drawResults();
};

let removeChip = (key, value) => {
    if (key == "townships" || key == "furnished") filters[key] = filters[key].filter((x) => x != value);
    else filters[key] = defaultFilters()[key];
    fillFilterForm();
    drawResults();
};

let searchListings = () => {
    let sort = document.getElementById("sortBy").value;
    let result = appData.listings.filter((l) => isPublic(l)
        && (!filters.keyword || (l.name + " " + l.street + " " + l.township).toLowerCase().includes(filters.keyword.toLowerCase()))
        && (!filters.university || l.nearUniversities.includes(filters.university))
        && (!filters.townships.length || filters.townships.includes(l.township))
        && (filters.type == "Any" || l.type == filters.type)
        && (!filters.min || l.rent >= Number(filters.min))
        && (!filters.max || l.rent <= Number(filters.max))
        && (filters.gender == "Any" || l.gender == filters.gender)
        && (!filters.furnished.length || filters.furnished.includes(l.furnished))
        && (!filters.availableOnly || l.availableRooms > 0));
    let sorters = { newest: (a, b) => b.created.localeCompare(a.created), low: (a, b) => a.rent - b.rent, high: (a, b) => b.rent - a.rent, rated: (a, b) => b.rating - a.rating };
    return result.sort(sorters[sort]);
};

let filterChips = () => {
    let chips = [];
    if (filters.keyword) chips.push(["keyword", "", `"${escapeHtml(filters.keyword)}"`]);
    if (filters.university && universityById(filters.university)) chips.push(["university", "", "Near " + escapeHtml(universityById(filters.university).name)]);
    filters.townships.forEach((t) => chips.push(["townships", t, t]));
    if (filters.type != "Any") chips.push(["type", "", filters.type]);
    if (filters.min) chips.push(["min", "", "From " + formatKs(filters.min)]);
    if (filters.max) chips.push(["max", "", "Up to " + formatKs(filters.max)]);
    if (filters.gender != "Any") chips.push(["gender", "", genderLabel(filters.gender)]);
    filters.furnished.forEach((f) => chips.push(["furnished", f, f]));
    if (filters.availableOnly) chips.push(["availableOnly", "", "Available only"]);
    return chips;
};

let drawResults = () => {
    let result = searchListings();
    let chips = filterChips();
    document.getElementById("resultCount").innerHTML = `<strong>${result.length} ${result.length == 1 ? "place" : "places"}</strong> found`;
    document.getElementById("showResultsBtn").textContent = `Show ${result.length} ${result.length == 1 ? "place" : "places"}`;
    document.getElementById("filterToggle").innerHTML = `<i class="fa-solid fa-sliders"></i> Filters${chips.length ? " (" + chips.length + ")" : ""}`;
    document.getElementById("filterChips").innerHTML = chips.map(([key, value, text]) => `<span class="chip">${text}<button onclick="removeChip('${key}', '${escapeHtml(value)}')" aria-label="Remove filter"><i class="fa-solid fa-xmark"></i></button></span>`).join("") + (chips.length ? `<button onclick="clearFilters()" class="text-sm font-semibold text-cyan-800 underline">Clear all</button>` : "");
    document.getElementById("resultList").innerHTML = result.length ? result.map((l) => listingCard(l, filters.university)).join("") : `<div class="sm:col-span-2 xl:col-span-3">${emptyState("fa-magnifying-glass", "No places match your filters", "Try another university or township, raise the maximum rent or turn off \"Available rooms only\".", '<button onclick="clearFilters()" class="btn btn-outline">Clear all filters</button>')}</div>`;
};

let loadListing = () => {
    let listing = listingById(getParam("id"));
    if (!listing) {
        document.querySelector("main").innerHTML = emptyState("fa-building", "This listing no longer exists", "It may have been removed by the owner.", `<a href="${url("src/views/listings/search.html")}" class="btn btn-primary">Search accommodation</a>`);
        return;
    }
    let user = getUser();
    let owner = ownerOf(listing);
    document.title = listing.name + " | Apartment & Hostel Finder";
    document.getElementById("crumbName").textContent = listing.name;
    if (!isPublic(listing)) document.getElementById("notPublicAlert").innerHTML = `<div class="alert alert-warning mb-4"><i class="fa-solid fa-eye-slash mt-1"></i><p><strong>Students can't see this listing yet.</strong> Verification status: ${listing.verification}. Only the owner and administrators can open this page.</p></div>`;
    document.getElementById("listingBadges").innerHTML = `<span class="chip">${listing.type}</span>${statusBadge(listing.availability)}`;
    document.getElementById("listingName").textContent = listing.name;
    document.getElementById("listingAddress").innerHTML = `<i class="fa-solid fa-location-dot"></i> ${escapeHtml(listing.house)}, ${escapeHtml(listing.street)}, ${listing.township} Township, Mandalay · ${ratingText(listing)}`;
    let photos = listing.photos;
    document.getElementById("gallery").innerHTML = photos.slice(0, 5).map((p, i) => `<div class="photo ph-${p.photo} ${i == 0 ? "col-span-2 row-span-2" : "hidden md:grid"}" role="img" aria-label="${p.category} photo">${p.img ? `<img src="${p.img}" alt="${p.category} photo">` : '<i class="fa-solid fa-building"></i>'}</div>`).join("");
    document.getElementById("photoCategories").textContent = "Photos: " + [...new Set(photos.map((p) => p.category))].join(", ");
    let facts = [["Monthly rent", formatKs(listing.rent)], ["Rooms available", listing.availableRooms + " of " + listing.totalRooms], ["Gender preference", genderLabel(listing.gender)], ["Furnished", listing.furnished], ["Availability", statusBadge(listing.availability)], ["Type", listing.type]];
    document.getElementById("keyFacts").innerHTML = facts.map(([label, value]) => `<div class="bg-slate-50 rounded-xl p-4"><dt class="text-sm text-gray-500">${label}</dt><dd class="font-bold mt-1">${value}</dd></div>`).join("");
    let near = listing.nearUniversities.map(universityById).filter(Boolean);
    document.getElementById("nearbyUniversities").innerHTML = near.length ? `<ul class="flex flex-wrap gap-2">${near.map((u) => `<li class="flex items-center gap-2 border border-gray-200 rounded-xl px-3 py-2 text-sm"><i class="fa-solid fa-graduation-cap text-cyan-800"></i><span><strong>${escapeHtml(u.name)}</strong> <span class="text-gray-500">· ${u.township}</span></span></li>`).join("")}</ul><p class="text-sm text-gray-500 mt-2">Listed by the owner. Check travel time before you book.</p>` : `<p class="text-gray-500">The owner hasn't listed any nearby universities.</p>`;
    document.getElementById("listingDescription").innerHTML = listing.description.split("\n\n").map((p) => `<p>${escapeHtml(p)}</p>`).join("");
    openCalendar("detailCalendar", listing.id, "view");
    document.getElementById("listingPrice").innerHTML = `${formatKs(listing.rent)} <span class="text-base font-normal text-gray-500">/ month</span>`;
    document.getElementById("listingRooms").textContent = `${listing.availableRooms} of ${listing.totalRooms} rooms available`;
    let pending = user && appData.bookings.find((b) => b.student == user.name && b.listing == listing.id && b.status == "Pending");
    let booking = `<a href="${url("src/views/student/request-booking.html?id=" + listing.id)}" class="btn btn-primary btn-lg w-full"><i class="fa-solid fa-paper-plane"></i> Request booking</a><p class="text-sm text-gray-500 text-center mt-2">No payment now. The owner will approve or decline your request.</p>`;
    if (user && user.role != "student") booking = `<p class="text-sm text-gray-500">Booking requests can only be sent from student accounts.</p>`;
    else if (listing.availability != "Available" || !listing.availableRooms) booking = `<button class="btn btn-light btn-lg w-full" disabled>Full, no rooms available</button>`;
    else if (pending) booking = `<button class="btn btn-light btn-lg w-full" disabled><i class="fa-solid fa-hourglass-half"></i> Request sent, Pending</button><p class="text-center text-sm mt-2"><a href="${url("src/views/student/my-requests.html")}" class="underline">View in My requests</a></p>`;
    document.getElementById("bookingArea").innerHTML = booking;
    document.getElementById("ownerContact").innerHTML = `<div class="flex items-center gap-3 mb-4"><span class="avatar">${initials(owner.name)}</span><div><p class="font-semibold">${escapeHtml(owner.name)}</p>${owner.verification == "Approved" ? '<p class="text-sm text-green-700 font-semibold"><i class="fa-solid fa-circle-check"></i> Verified owner</p>' : '<p class="text-sm text-gray-500">Not yet verified</p>'}</div></div>
        <p><i class="fa-solid fa-phone w-5 text-gray-500"></i> ${owner.phone}</p><p class="mt-1"><i class="fa-regular fa-envelope w-5 text-gray-500"></i> ${owner.email}</p>`;
    refreshPage = () => drawFavouriteButton(listing);
    drawFavouriteButton(listing);
    drawReviews(listing, user);
};

let drawFavouriteButton = (listing) => {
    let user = getUser();
    if (user && user.role != "student") return;
    let saved = user && appData.favourites.includes(listing.id);
    document.getElementById("favouriteArea").innerHTML = `<button onclick="toggleFavourite(${listing.id})" class="btn ${saved ? "btn-primary" : "btn-outline"}"><i class="fa-${saved ? "solid" : "regular"} fa-heart"></i> ${saved ? "Saved to favourites" : "Save to favourites"}</button>`;
};

let drawReviews = (listing, user) => {
    let reviews = appData.reviews.filter((r) => r.listing == listing.id && r.status == "Visible");
    let canReview = user && appData.bookings.find((b) => b.student == user.name && b.listing == listing.id && b.status == "Approved" && !b.reviewed);
    document.getElementById("reviewAction").innerHTML = canReview ? `<a href="${url("src/views/student/write-review.html?booking=" + canReview.id)}" class="btn btn-outline btn-sm"><i class="fa-regular fa-star"></i> Write a review</a>` : "Only students who booked here can write a review";
    if (listing.reviewCount) {
        let bars = [5, 4, 3, 2, 1].map((s) => {
            let count = reviews.filter((r) => r.rating == s).length;
            return `<div class="flex items-center gap-2 text-sm"><span class="w-3">${s}</span><i class="fa-solid fa-star text-xs"></i><div class="bar-track"><div class="bar-fill !bg-amber-500" style="width:${reviews.length ? count / reviews.length * 100 : 0}%"></div></div><span class="w-4 text-gray-500">${count}</span></div>`;
        }).join("");
        document.getElementById("reviewSummary").innerHTML = `<div class="panel flex flex-col sm:flex-row gap-6 items-center mb-2"><div class="text-center min-w-28"><p class="text-4xl font-extrabold">${listing.rating.toFixed(1)}</p>${starRow(listing.rating)}<p class="text-sm text-gray-500">${listing.reviewCount} reviews</p></div><div class="flex-1 w-full space-y-1">${bars}</div></div>`;
    }
    document.getElementById("reviewList").innerHTML = reviews.length ? reviews.map((r) => `<article class="py-5 flex gap-3"><span class="avatar">${initials(r.student)}</span><div><p class="font-semibold">${escapeHtml(r.student)}</p><p class="text-sm text-gray-500">${starRow(r.rating)} · Stayed here · ${formatDate(r.date)}</p><h3 class="font-bold mt-2">${escapeHtml(r.title)}</h3><p class="text-gray-600">${escapeHtml(r.comment)}</p></div></article>`).join("") : `<p class="text-gray-500 py-4">No reviews yet.</p>`;
};

let loadPlans = () => {
    document.getElementById("planCards").innerHTML = planCards((plan) => `<button onclick="getPlan('${plan.name}')" class="btn ${plan.featured ? "btn-primary" : "btn-outline"} w-full mt-auto">Get plan</button>`);
};

let getPlan = (planName) => {
    let user = getUser();
    if (!user) return goToLogin("Log in with a property owner account to get a plan.");
    if (user.role != "owner") return showToast("Only property owner accounts can get a plan.");
    location.href = url("src/views/owner/subscription.html?plan=" + planName);
};

let loadLogin = () => {
    let note = sessionStorage.getItem("loginNote");
    if (note) {
        document.getElementById("loginNote").innerHTML = `<div class="alert alert-info mb-4"><i class="fa-solid fa-circle-info mt-1"></i><p>${note}</p></div>`;
        sessionStorage.removeItem("loginNote");
    }
    document.getElementById("demoAccounts").innerHTML = demoAccounts.map((a) => `<button type="button" onclick="fillLogin('${a.email}', '${a.password}')" class="w-full text-left bg-white border border-gray-200 rounded-xl px-4 py-3 hover:border-cyan-800">
        <span class="block font-semibold">${a.suspended ? "Suspended student" : { student: "Student", owner: "Property owner", admin: "Administrator" }[a.role]}</span><span class="text-sm text-gray-500">${a.email} · ${a.password}</span></button>`).join("");
};

let fillLogin = (email, password) => {
    document.getElementById("loginEmail").value = email;
    document.getElementById("loginPassword").value = password;
    setError("loginEmail", "");
    setError("loginPassword", "");
    document.getElementById("loginError").classList.add("hidden");
};

let togglePassword = (id, button) => {
    let input = document.getElementById(id);
    input.type = input.type == "password" ? "text" : "password";
    button.innerHTML = `<i class="fa-regular fa-eye${input.type == "password" ? "" : "-slash"}"></i>`;
};

let loginUser = (event) => {
    event.preventDefault();
    let valid = validateForm({ loginEmail: rules.email, loginPassword: (v) => v ? "" : "Enter your password" });
    if (!valid) return;
    let email = document.getElementById("loginEmail").value.trim().toLowerCase();
    let password = document.getElementById("loginPassword").value;
    let account = demoAccounts.find((a) => a.email == email && a.password == password);
    let errorBox = document.getElementById("loginError");
    if (!account) {
        errorBox.innerHTML = `<i class="fa-solid fa-circle-xmark mt-1"></i><p><strong>Incorrect email or password.</strong> Check your details and try again.</p>`;
        errorBox.classList.remove("hidden");
        document.getElementById("loginPassword").value = "";
        return;
    }
    let suspended = account.role == "student" ? appData.students.find((s) => s.email == email)?.account == "Suspended" : account.role == "owner" && ownerByKey(account.key)?.account == "Suspended";
    if (suspended) {
        errorBox.innerHTML = `<i class="fa-solid fa-ban mt-1"></i><p><strong>Your account is suspended.</strong> You cannot log in right now. Contact the administrator at support@example.com.</p>`;
        errorBox.classList.remove("hidden");
        return;
    }
    localStorage.setItem("currentUser", JSON.stringify({ email: account.email, role: account.role, name: account.name, key: account.key }));
    let next = getParam("next");
    let roleFolder = next && next.match(/\/(student|owner|admin)\//);
    if (next && (!roleFolder || roleFolder[1] == account.role)) location.href = next;
    else location.href = dashboardFor(account.role);
};

let pickRole = (button, role) => {
    document.querySelectorAll(".role-option").forEach((b) => {
        b.classList.toggle("selected", b == button);
        b.setAttribute("aria-checked", b == button);
    });
    let link = document.getElementById("continueBtn");
    link.href = url("src/auth/register-" + role + ".html");
    link.textContent = role == "student" ? "Continue as a student" : "Continue as a property owner";
};

let emailRule = (v) => {
    let message = rules.email(v);
    if (message) return message;
    let email = v.trim().toLowerCase();
    let used = appData.students.some((s) => s.email == email) || appData.owners.some((o) => o.email == email);
    return used ? "An account with this email already exists. Log in instead?" : "";
};

let registerStudent = (event) => {
    event.preventDefault();
    let valid = validateForm({
        sFirstName: rules.name, sLastName: rules.name, sEmail: emailRule, sPhone: rules.phone, sDob: rules.pastDate, sPassword: rules.password,
        sConfirm: (v) => !v ? "Confirm your password" : v != document.getElementById("sPassword").value ? "Passwords do not match" : ""
    });
    if (!valid) return;
    let name = document.getElementById("sFirstName").value.trim() + " " + document.getElementById("sLastName").value.trim();
    appData.students.unshift({ key: "s" + Date.now(), name, email: document.getElementById("sEmail").value.trim().toLowerCase(), phone: document.getElementById("sPhone").value.trim(), gender: document.querySelector("[name=sGender]:checked").value, dob: document.getElementById("sDob").value, joined: todayIso(), account: "Active" });
    saveData();
    sessionStorage.setItem("loginNote", "<strong>Your student account has been created.</strong> Until the PHP backend is connected, log in with the demo student account.");
    location.href = url("src/auth/login.html");
};

let registerOwner = (event) => {
    event.preventDefault();
    let valid = validateForm({
        oFirstName: rules.name, oLastName: rules.name, oEmail: emailRule, oPhone: rules.phone, oAddress: rules.required, oPassword: rules.password,
        oConfirm: (v) => !v ? "Confirm your password" : v != document.getElementById("oPassword").value ? "Passwords do not match" : ""
    });
    if (!valid) return;
    let name = document.getElementById("oFirstName").value.trim() + " " + document.getElementById("oLastName").value.trim();
    appData.owners.push({ key: "o" + Date.now(), name, phone: document.getElementById("oPhone").value.trim(), email: document.getElementById("oEmail").value.trim().toLowerCase(), verification: "Pending", account: "Active", joined: todayIso(), reason: "" });
    saveData();
    sessionStorage.setItem("loginNote", "<strong>Your owner account has been created and is waiting for verification.</strong> Until the PHP backend is connected, log in with the demo owner account.");
    location.href = url("src/auth/login.html");
};

let myBookings = () => appData.bookings.filter((b) => b.student == getUser().name);

let myStudent = () => appData.students.find((s) => s.email == getUser().email);

let statCard = (icon, label, value, note, tone, link) => `<a href="${url(link)}" class="bg-white border border-gray-200 hover:border-cyan-800 rounded-2xl p-5 flex gap-4 items-start transition">
    <span class="w-12 h-12 rounded-xl grid place-items-center text-lg ${tone}"><i class="fa-solid ${icon}"></i></span>
    <span><span class="block text-sm font-semibold text-gray-500">${label}</span><span class="block text-3xl font-extrabold">${value}</span><span class="block text-sm text-gray-500">${note}</span></span></a>`;

let requestRows = (list, withActions) => list.map((b) => {
    let l = listingById(b.listing);
    let response = b.response ? escapeHtml(b.response) : `<span class="text-gray-500">${b.status == "Pending" ? "No reply yet" : "—"}</span>`;
    let action = `<a href="${url("src/views/listings/details.html?id=" + l.id)}" class="btn btn-light btn-sm">View listing</a>`;
    if (b.status == "Pending") action = `<button onclick="cancelRequest('${b.id}')" class="btn btn-danger btn-sm">Cancel request</button>`;
    else if (b.status == "Approved" && !b.reviewed) action = `<a href="${url("src/views/student/write-review.html?booking=" + b.id)}" class="btn btn-outline btn-sm">Write a review</a>`;
    else if (b.status == "Approved") action = `<span class="text-sm text-gray-500"><i class="fa-solid fa-check"></i> Reviewed</span>`;
    return `<tr><td><div class="flex items-center gap-3 min-w-56">${thumbBox(l)}<div><a href="${url("src/views/listings/details.html?id=" + l.id)}" class="font-semibold hover:text-cyan-800">${escapeHtml(l.name)}</a><p class="text-sm text-gray-500">${l.township} · ${formatKs(l.rent)}</p></div></div></td>
        <td class="whitespace-nowrap">${formatDate(b.requested)}</td><td class="whitespace-nowrap">${formatDate(b.date)}</td><td>${statusBadge(b.status)}</td><td class="text-sm min-w-56">${response}</td>${withActions ? `<td class="text-right">${action}</td>` : ""}</tr>`;
}).join("");

let requestTable = (title, list, withActions, tools = "") => tableCard(title, ["Listing", "Requested", "Booking date", "Status", "Owner response"].concat(withActions ? ["Actions"] : []), requestRows(list, withActions), tools);

let loadStudentDashboard = () => {
    let user = getUser();
    let mine = myBookings();
    let pending = mine.filter((b) => b.status == "Pending");
    let approved = mine.filter((b) => b.status == "Approved");
    let lastApproved = approved[0] && listingById(approved[0].listing);
    document.getElementById("welcomeTitle").textContent = "Welcome back, " + user.name.split(" ").slice(0, 2).join(" ");
    document.getElementById("statCards").innerHTML = statCard("fa-heart", "Saved favourites", appData.favourites.length, "Places you liked", "bg-cyan-50 text-cyan-800", "src/views/student/favourites.html")
        + statCard("fa-hourglass-half", "Pending requests", pending.length, "Waiting for the owner's reply", "bg-amber-100 text-amber-700", "src/views/student/my-requests.html")
        + statCard("fa-circle-check", "Approved requests", approved.length, lastApproved ? escapeHtml(lastApproved.name) : "None yet", "bg-green-100 text-green-700", "src/views/student/my-requests.html");
    if (lastApproved) document.getElementById("approvedAlert").innerHTML = `<div class="alert alert-success mb-6 flex-wrap"><i class="fa-solid fa-circle-check mt-1"></i><p class="flex-1"><strong>${escapeHtml(lastApproved.name)} approved your request.</strong> Contact the owner on ${ownerOf(lastApproved).phone} to arrange your move-in.</p><a href="${url("src/views/student/my-requests.html")}" class="btn btn-success btn-sm">View request</a></div>`;
    document.getElementById("recentRequests").innerHTML = mine.length ? requestTable("Recent booking requests", mine.slice(0, 3), false, `<a href="${url("src/views/student/my-requests.html")}" class="text-sm font-semibold text-cyan-800">View all</a>`) : emptyState("fa-envelope-open-text", "No booking requests yet", "When you send a request, you can follow it here.", `<a href="${url("src/views/listings/search.html")}" class="btn btn-primary">Find a place</a>`);
    refreshPage = loadStudentDashboard;
    let favourites = appData.favourites.slice(-3).reverse().map(listingById).filter(Boolean);
    document.getElementById("recentFavourites").innerHTML = favourites.length ? favourites.map((l) => listingCard(l)).join("") : `<div class="sm:col-span-2 lg:col-span-3">${emptyState("fa-heart", "You haven't saved any places yet", "Tap the heart on any listing to keep it for later.", `<a href="${url("src/views/listings/search.html")}" class="btn btn-primary">Browse accommodation</a>`)}</div>`;
};

let loadFavourites = () => {
    let favourites = appData.favourites.slice().reverse().map(listingById).filter(Boolean);
    document.getElementById("favouriteCount").textContent = favourites.length + " saved " + (favourites.length == 1 ? "place" : "places");
    document.getElementById("favouriteList").innerHTML = favourites.length ? favourites.map((l) => listingCard(l)).join("") : `<div class="sm:col-span-2 lg:col-span-3">${emptyState("fa-heart", "You haven't saved any places yet", "Tap the heart on any listing to keep it here for later.", `<a href="${url("src/views/listings/search.html")}" class="btn btn-primary">Browse accommodation</a>`)}</div>`;
    refreshPage = loadFavourites;
};

let bookingListing = null;

let loadRequestBooking = () => {
    bookingListing = listingById(getParam("id"));
    if (!bookingListing || !isPublic(bookingListing) || !bookingListing.availableRooms) {
        document.querySelector("main").innerHTML = `<div class="max-w-xl mx-auto px-4">${emptyState("fa-building", "This place can't be booked", "It may be full, hidden or removed by the owner.", `<a href="${url("src/views/listings/search.html")}" class="btn btn-primary">Search accommodation</a>`)}</div>`;
        return;
    }
    let l = bookingListing;
    let student = myStudent();
    document.getElementById("crumbListing").textContent = l.name;
    document.getElementById("crumbListing").href = url("src/views/listings/details.html?id=" + l.id);
    document.getElementById("cancelLink").href = url("src/views/listings/details.html?id=" + l.id);
    document.getElementById("myContact").textContent = `${student.name} · ${student.phone} · ${student.email}`;
    document.getElementById("bookingSummary").innerHTML = `${photoBox(l)}<div class="p-5"><div class="flex gap-2 mb-2"><span class="chip">${l.type}</span>${statusBadge(l.availability)}</div><h2 class="text-xl font-bold">${escapeHtml(l.name)}</h2><p class="text-sm text-gray-500 mb-4"><i class="fa-solid fa-location-dot"></i> ${escapeHtml(l.street)}, ${l.township}</p>
        <dl class="grid grid-cols-2 gap-y-2 text-sm"><dt class="text-gray-500">Monthly rent</dt><dd class="font-bold">${formatKs(l.rent)}</dd><dt class="text-gray-500">Rooms available</dt><dd>${l.availableRooms} of ${l.totalRooms}</dd><dt class="text-gray-500">Gender</dt><dd>${genderLabel(l.gender)}</dd><dt class="text-gray-500">Owner</dt><dd>${escapeHtml(ownerOf(l).name)}</dd></dl></div>`;
    onDatePicked = (iso) => {
        document.getElementById("bookingDate").value = iso;
        document.getElementById("selectedDate").textContent = "Selected: " + formatDate(iso, true);
        setError("bookingDate", "");
    };
    openCalendar("bookingCalendar", l.id, "pick");
};

let sendBookingRequest = (event) => {
    event.preventDefault();
    let l = bookingListing;
    let date = document.getElementById("bookingDate").value;
    let message = !date ? "Choose a booking date from the calendar" : dateStatus(l, date) != "open" ? "That date is no longer available. Choose another date" : "";
    if (!setError("bookingDate", message)) return;
    let id = "B-0" + appData.nextBookingNumber++;
    appData.bookings.unshift({ id, student: getUser().name, listing: l.id, requested: todayIso(), date, message: document.getElementById("bookingMessage").value.trim(), status: "Pending", response: "" });
    saveData();
    document.getElementById("bookingWrap").innerHTML = `<div class="lg:col-span-12 panel !p-10 text-center max-w-xl mx-auto">
        <span class="w-16 h-16 rounded-full bg-green-100 text-green-700 text-2xl grid place-items-center mx-auto mb-4"><i class="fa-solid fa-check"></i></span>
        <h1 class="text-2xl font-bold" role="status">Booking request sent</h1>
        <p class="text-gray-500 mt-2 mb-6">Your request for <strong>${escapeHtml(l.name)}</strong> (booking date ${formatDate(date, true)}) is now ${statusBadge("Pending")}. The owner will approve or decline it, and you'll see the reply in My requests.</p>
        <div class="flex flex-wrap justify-center gap-2"><a href="${url("src/views/student/my-requests.html")}" class="btn btn-primary">Go to My requests</a><a href="${url("src/views/listings/search.html")}" class="btn btn-light">Keep browsing</a></div></div>`;
    window.scrollTo(0, 0);
};

let requestTab = "All";

let loadMyRequests = () => {
    let mine = myBookings();
    let count = (s) => s == "All" ? mine.length : mine.filter((b) => b.status == s).length;
    document.getElementById("requestTabs").innerHTML = ["All", "Pending", "Approved", "Declined", "Cancelled"].map((s) => `<button onclick="requestTab = '${s}'; loadMyRequests()" class="tab ${s == requestTab ? "active" : ""}">${s} (${count(s)})</button>`).join("");
    let list = requestTab == "All" ? mine : mine.filter((b) => b.status == requestTab);
    document.getElementById("requestTable").innerHTML = list.length ? requestTable("Booking history", list, true) : emptyState("fa-envelope-open-text", requestTab == "All" ? "No booking requests yet" : "No " + requestTab.toLowerCase() + " requests", "Requests you send from a listing page appear here.", `<a href="${url("src/views/listings/search.html")}" class="btn btn-primary">Find a place</a>`);
};

let cancelRequest = (id) => {
    let booking = appData.bookings.find((b) => b.id == id);
    let listing = listingById(booking.listing);
    confirmBox("Cancel this booking request?", `Your request for ${listing.name} on ${formatDate(booking.date, true)} will be cancelled. The owner will no longer see it as pending.`, "Cancel request", () => {
        booking.status = "Cancelled";
        saveData();
        loadMyRequests();
        showToast("Request cancelled.");
    });
};

let reviewBooking = null;

let loadReviewForm = () => {
    reviewBooking = appData.bookings.find((b) => b.id == getParam("booking"));
    if (!reviewBooking || reviewBooking.student != getUser().name || reviewBooking.status != "Approved" || reviewBooking.reviewed) {
        document.getElementById("reviewWrap").innerHTML = `<div class="alert alert-info mb-4"><i class="fa-solid fa-circle-info mt-1"></i><p><strong>You can review a place after your booking request is approved.</strong> Reviews come only from students who booked, so they stay trustworthy.</p></div><a href="${url("src/views/student/my-requests.html")}" class="btn btn-primary">Back to My requests</a>`;
        return;
    }
    let l = listingById(reviewBooking.listing);
    document.getElementById("reviewListing").innerHTML = `${thumbBox(l)}<div><p class="text-sm text-gray-500">You are reviewing</p><h1 class="text-xl font-bold">${escapeHtml(l.name)}</h1><p class="text-sm text-gray-500">${l.township} · booking ${reviewBooking.id} approved</p></div>`;
};

let ratingChanged = () => {
    let labels = ["", "Poor", "Fair", "Good", "Very good", "Excellent"];
    let value = document.querySelector("[name=rating]:checked").value;
    document.getElementById("ratingLabel").textContent = value + " out of 5 · " + labels[value];
    document.getElementById("ratingError").innerHTML = "";
};

let submitReview = (event) => {
    event.preventDefault();
    let rating = document.querySelector("[name=rating]:checked");
    let valid = validateForm({ reviewTitle: (v) => v.trim() ? "" : "Give your review a title", reviewComment: (v) => v.trim().length >= 20 ? "" : "Please write at least 20 characters so other students find it useful" });
    document.getElementById("ratingError").innerHTML = rating ? "" : `<i class="fa-solid fa-circle-exclamation"></i> Choose a star rating`;
    if (!valid || !rating) return;
    let l = listingById(reviewBooking.listing);
    reviewBooking.reviewed = true;
    appData.reviews.unshift({ id: Date.now(), listing: l.id, student: getUser().name, rating: Number(rating.value), title: document.getElementById("reviewTitle").value.trim(), comment: document.getElementById("reviewComment").value.trim(), date: todayIso(), status: "Visible" });
    l.rating = (l.rating * l.reviewCount + Number(rating.value)) / (l.reviewCount + 1);
    l.reviewCount += 1;
    saveData();
    location.href = url("src/views/listings/details.html?id=" + l.id);
};

let loadStudentProfile = () => {
    let s = myStudent();
    document.getElementById("profileAvatar").textContent = initials(s.name);
    document.getElementById("profileName").textContent = s.name;
    document.getElementById("profileSince").textContent = "Student · member since " + formatDate(s.joined);
    document.getElementById("pName").value = s.name;
    document.getElementById("pEmail").value = s.email;
    document.getElementById("pPhone").value = s.phone;
    document.getElementById("pGender").value = s.gender;
    document.getElementById("pDob").value = s.dob;
};

let saveStudentProfile = (event) => {
    event.preventDefault();
    if (!validateForm({ pName: rules.name, pPhone: rules.phone, pDob: rules.pastDate })) return;
    let s = myStudent();
    let oldName = s.name;
    s.name = document.getElementById("pName").value.trim();
    s.phone = document.getElementById("pPhone").value.trim();
    s.gender = document.getElementById("pGender").value;
    s.dob = document.getElementById("pDob").value;
    appData.bookings.forEach((b) => { if (b.student == oldName) b.student = s.name; });
    appData.reviews.forEach((r) => { if (r.student == oldName) r.student = s.name; });
    saveData();
    let user = getUser();
    user.name = s.name;
    localStorage.setItem("currentUser", JSON.stringify(user));
    renderNavbar(user);
    loadStudentProfile();
    showToast(`<i class="fa-solid fa-circle-check"></i> Profile updated.`);
};

let me = () => ownerByKey(getUser().key);

let myListings = () => appData.listings.filter((l) => l.owner == getUser().key);

let myRequests = () => appData.bookings.filter((b) => listingById(b.listing)?.owner == getUser().key);

let ownerStat = (icon, label, value, note, tone, link) => `<a href="${url(link)}" class="stat-card"><span class="stat-icon ${tone}"><i class="fa-solid ${icon}"></i></span><div><p class="stat-label">${label}</p><p class="stat-value">${value}</p><p class="stat-note">${note}</p></div></a>`;

let loadOwnerDashboard = () => {
    let listings = myListings();
    let requests = myRequests();
    let pending = requests.filter((b) => b.status == "Pending");
    let active = appData.subscriptions.find((s) => s.owner == getUser().key && s.status == "Active");
    let waiting = appData.subscriptions.find((s) => s.owner == getUser().key && s.status == "Pending");
    let hour = new Date().getHours();
    document.getElementById("greeting").textContent = (hour < 12 ? "Good morning, " : hour < 18 ? "Good afternoon, " : "Good evening, ") + getUser().name + ".";
    let daysLeft = active ? Math.round((new Date(active.end) - new Date(todayIso())) / 86400000) : 0;
    if (waiting) document.getElementById("planAlert").innerHTML = `<div class="alert alert-info mb-6 flex-wrap"><i class="fa-solid fa-hourglass-half mt-1"></i><p class="flex-1"><strong>Your payment screenshot is being checked.</strong> Your new plan starts after the administrator confirms the payment.</p><a href="${url("src/views/owner/subscription.html")}" class="btn btn-light btn-sm">View</a></div>`;
    else if (!active) document.getElementById("planAlert").innerHTML = `<div class="alert alert-warning mb-6 flex-wrap"><i class="fa-solid fa-triangle-exclamation mt-1"></i><p class="flex-1"><strong>You don't have an active plan.</strong> Choose a plan so students can see your listings.</p><a href="${url("src/views/owner/subscription.html")}" class="btn btn-accent btn-sm">Choose a plan</a></div>`;
    else if (daysLeft <= 7) document.getElementById("planAlert").innerHTML = `<div class="alert alert-warning mb-6 flex-wrap"><i class="fa-solid fa-triangle-exclamation mt-1"></i><p class="flex-1"><strong>Your subscription expires in ${daysLeft} ${daysLeft == 1 ? "day" : "days"} (${formatDate(active.end, true)}).</strong> Renew now so your listings stay visible to students.</p><a href="${url("src/views/owner/subscription.html")}" class="btn btn-accent btn-sm">Renew plan</a></div>`;
    let waitingListings = listings.filter((l) => l.verification == "Pending").length;
    document.getElementById("ownerStats").innerHTML = ownerStat("fa-building", "Total listings", listings.length, "All your properties", "", "src/views/owner/listings.html")
        + ownerStat("fa-eye", "Active listings", listings.filter(isPublic).length, waitingListings ? waitingListings + " waiting for approval" : "Visible to students", "green", "src/views/owner/listings.html")
        + ownerStat("fa-hourglass-half", "Pending booking requests", pending.length, pending.length ? "Reply within 3 days" : "All answered", "amber", "src/views/owner/booking-requests.html")
        + ownerStat("fa-credit-card", "Current plan", active ? active.plan : "None", active ? "Active until " + formatDate(active.end) : "Choose a plan", "", "src/views/owner/subscription.html");
    let rows = requests.slice(0, 5).map((b) => `<tr><td><div class="flex items-center gap-3"><span class="avatar">${initials(b.student)}</span><span class="font-semibold">${escapeHtml(b.student)}</span></div></td><td>${escapeHtml(listingById(b.listing).name)}</td><td class="whitespace-nowrap">${formatDate(b.date)}</td><td>${statusBadge(b.status)}</td><td class="text-right"><a href="${url("src/views/owner/booking-requests.html")}" class="btn ${b.status == "Pending" ? "btn-primary" : "btn-light"} btn-sm">${b.status == "Pending" ? "Respond" : "View"}</a></td></tr>`).join("");
    document.getElementById("recentOwnerRequests").innerHTML = requests.length ? tableCard("Recent booking requests", ["Student", "Listing", "Booking date", "Status", ""], rows, `<a href="${url("src/views/owner/booking-requests.html")}" class="text-sm font-semibold text-cyan-800">View all</a>`) : emptyState("fa-envelope-open-text", "No booking requests yet", "Requests from students appear here.");
};

let loadOwnerListings = () => {
    let listings = myListings();
    if (!listings.length) {
        document.getElementById("ownerListingTable").innerHTML = emptyState("fa-building", "You haven't added a listing yet", "Add your apartment or hostel with photos and room details. An administrator will check it before it goes live.", `<a href="${url("src/views/owner/add-listing.html")}" class="btn btn-primary">Add your first listing</a>`);
        return;
    }
    document.getElementById("listingSummary").textContent = `${listings.length} listings · ${listings.filter(isPublic).length} visible to students`;
    let tools = `<input id="olSearch" type="search" class="input !w-52 !py-2" placeholder="Search by name" oninput="drawOwnerListingRows()">
        <select id="olVerification" class="input !w-auto !py-2" onchange="drawOwnerListingRows()"><option value="">All verification</option><option>Pending</option><option>Approved</option><option>Rejected</option></select>
        <select id="olAvailability" class="input !w-auto !py-2" onchange="drawOwnerListingRows()"><option value="">All availability</option><option>Available</option><option>Full</option><option>Unavailable</option></select>`;
    document.getElementById("ownerListingTable").innerHTML = tableCard("All listings", ["Listing", "Type", "Township", "Rent / month", "Rooms free", "Availability", "Verification", "Actions"], "", tools);
    drawOwnerListingRows();
};

let drawOwnerListingRows = () => {
    let search = document.getElementById("olSearch").value.toLowerCase();
    let verification = document.getElementById("olVerification").value;
    let availability = document.getElementById("olAvailability").value;
    let listings = myListings().filter((l) => l.name.toLowerCase().includes(search) && (!verification || l.verification == verification) && (!availability || l.availability == availability));
    document.querySelector("#ownerListingTable tbody").innerHTML = listings.length ? listings.map((l) => `<tr>
        <td><div class="flex items-center gap-3 min-w-56">${thumbBox(l)}<div><a href="${url("src/views/listings/details.html?id=" + l.id)}" class="font-semibold hover:text-cyan-800">${escapeHtml(l.name)}</a><p class="text-sm text-gray-500">ID ${l.id}</p></div></div></td>
        <td>${l.type}</td><td>${l.township}</td><td class="whitespace-nowrap">${formatKs(l.rent)}</td><td>${l.availableRooms} / ${l.totalRooms}</td><td>${statusBadge(l.availability)}</td>
        <td>${statusBadge(l.verification)}${l.reason ? `<p class="text-sm text-red-700 mt-1">${escapeHtml(l.reason)}</p>` : ""}</td>
        <td class="text-right whitespace-nowrap"><a href="${url("src/views/listings/details.html?id=" + l.id)}" class="btn btn-light btn-sm" title="View"><i class="fa-regular fa-eye"></i></a> <a href="${url("src/views/owner/booking-dates.html?id=" + l.id)}" class="btn btn-light btn-sm" title="Booking dates"><i class="fa-regular fa-calendar"></i></a> <a href="${url("src/views/owner/edit-listing.html?id=" + l.id)}" class="btn btn-light btn-sm" title="Edit details and photos"><i class="fa-solid fa-pen"></i></a> <button onclick="deleteListing(${l.id}, false)" class="btn btn-danger btn-sm" title="Delete"><i class="fa-regular fa-trash-can"></i></button></td></tr>`).join("") : `<tr><td colspan="8" class="text-center text-gray-500 py-8">No listings match these filters.</td></tr>`;
};

let deleteListing = (id, fromForm) => {
    let listing = listingById(id);
    confirmBox(`Delete "${listing.name}"?`, "The listing and its photos will be removed from the website. Any pending booking requests for it will be marked Cancelled. This cannot be undone.", "Delete listing", () => {
        appData.bookings.forEach((b) => { if (b.listing == id && b.status == "Pending") b.status = "Cancelled"; });
        appData.listings = appData.listings.filter((l) => l.id != id);
        appData.favourites = appData.favourites.filter((x) => x != id);
        saveData();
        if (fromForm) location.href = url("src/views/owner/listings.html");
        else loadOwnerListings();
        showToast(`Deleted "${escapeHtml(listing.name)}".`);
    });
};

let editingId = null;
let formPhotos = [];
let formProof = null;

let loadListingForm = (id) => {
    let listing = id ? listingById(id) : null;
    if (id && (!listing || listing.owner != getUser().key)) {
        document.querySelector("main").innerHTML = emptyState("fa-building", "Listing not found", "It may have been deleted.", `<a href="${url("src/views/owner/listings.html")}" class="btn btn-primary">Back to My listings</a>`);
        return;
    }
    editingId = listing ? listing.id : null;
    document.getElementById("lTownship").innerHTML = `<option value="">Choose a township</option>` + activeTownships().map((t) => `<option>${t}</option>`).join("");
    document.getElementById("photoCategory").innerHTML = photoCategories.map((c) => `<option>${c}</option>`).join("");
    document.getElementById("proofType").innerHTML = `<option value="">Choose document type</option>` + proofTypes.map((t) => `<option>${t}</option>`).join("");
    document.getElementById("lUniversities").innerHTML = activeUniversities().map((u) => `<label class="check"><input type="checkbox" name="lUniversity" value="${u.id}" ${listing && listing.nearUniversities.includes(u.id) ? "checked" : ""}><span>${escapeHtml(u.name)} <span class="text-sm text-gray-500">· ${u.township}</span></span></label>`).join("");
    formPhotos = listing ? listing.photos.map((p) => ({ ...p })) : [];
    formProof = listing ? { ...listing.proof } : null;
    if (listing) {
        document.getElementById("viewPublicLink").href = url("src/views/listings/details.html?id=" + listing.id);
        document.getElementById("datesLink").href = url("src/views/owner/booking-dates.html?id=" + listing.id);
        let values = { lName: listing.name, lDescription: listing.description, lTownship: listing.township, lStreet: listing.street, lHouse: listing.house, lRent: listing.rent, lTotal: listing.totalRooms, lAvailable: listing.availableRooms, lAvailability: listing.availability, proofType: listing.proof.type };
        Object.entries(values).forEach(([fieldId, value]) => document.getElementById(fieldId).value = value);
        [["lType", listing.type], ["lGender", listing.gender], ["lFurnished", listing.furnished]].forEach(([name, value]) => document.querySelector(`[name=${name}][value="${value}"]`).checked = true);
    }
    drawPhotos();
    drawProof();
};

let photoTile = (p) => p.img ? `<div class="photo h-28"><img src="${p.img}" alt="${p.category} photo"></div>` : `<div class="photo ph-${p.photo} h-28 !text-2xl"><i class="fa-solid fa-building"></i></div>`;

let drawPhotos = () => {
    document.getElementById("photoGrid").innerHTML = formPhotos.map((p, i) => `<div class="photo-thumb">${photoTile(p)}${i == 0 ? '<span class="cover-tag">Main photo</span>' : ""}
        <div class="p-2 space-y-2"><select onchange="formPhotos[${i}].category = this.value" class="input !py-1.5 !text-sm" aria-label="Photo ${i + 1} shows">${photoCategories.map((c) => `<option ${c == p.category ? "selected" : ""}>${c}</option>`).join("")}</select>
        <div class="flex gap-1"><label for="replace${i}" class="btn btn-light btn-sm flex-1 cursor-pointer"><i class="fa-solid fa-arrows-rotate"></i> Replace</label><input type="file" id="replace${i}" class="hidden" accept="image/jpeg,image/png" onchange="replacePhoto(${i}, this.files[0])">
        ${i ? `<button type="button" onclick="makeMainPhoto(${i})" class="btn btn-light btn-sm" title="Make main photo"><i class="fa-regular fa-star"></i></button>` : ""}
        <button type="button" onclick="formPhotos.splice(${i}, 1); drawPhotos()" class="btn btn-danger btn-sm" title="Remove photo"><i class="fa-regular fa-trash-can"></i></button></div></div></div>`).join("");
};

let photoProblem = (file) => !/^image\/(jpeg|png)$/.test(file.type) ? `"${escapeHtml(file.name)}" was not added: only JPG and PNG files are allowed.` : file.size > 2 * 1024 * 1024 ? `"${escapeHtml(file.name)}" was not added: it is larger than 2 MB.` : "";

let resizeImage = (file, done) => {
    let reader = new FileReader();
    reader.onload = () => {
        let image = new Image();
        image.onload = () => {
            let scale = Math.min(1, 800 / image.width);
            let canvas = document.createElement("canvas");
            canvas.width = image.width * scale;
            canvas.height = image.height * scale;
            canvas.getContext("2d").drawImage(image, 0, 0, canvas.width, canvas.height);
            done(canvas.toDataURL("image/jpeg", 0.75));
        };
        image.src = reader.result;
    };
    reader.readAsDataURL(file);
};

let addPhotos = (files) => {
    let problems = [];
    [...files].forEach((file) => {
        let problem = photoProblem(file);
        if (!problem && formPhotos.length >= 8) problem = `"${escapeHtml(file.name)}" was not added: the maximum is 8 photos.`;
        if (problem) return problems.push(problem);
        let photo = { category: document.getElementById("photoCategory").value, photo: (formPhotos.length % 6) + 1, img: "" };
        formPhotos.push(photo);
        resizeImage(file, (dataUrl) => { photo.img = dataUrl; drawPhotos(); });
    });
    document.getElementById("photoError").innerHTML = problems.join("<br>");
    drawPhotos();
};

let dropPhotos = (event) => {
    event.preventDefault();
    event.currentTarget.classList.remove("over");
    addPhotos(event.dataTransfer.files);
};

let replacePhoto = (index, file) => {
    if (!file) return;
    let problem = photoProblem(file);
    document.getElementById("photoError").innerHTML = problem;
    if (problem) return;
    resizeImage(file, (dataUrl) => {
        formPhotos[index].img = dataUrl;
        drawPhotos();
        showToast(`Photo ${index + 1} replaced. Save the listing to keep the change.`);
    });
};

let makeMainPhoto = (index) => {
    formPhotos.unshift(formPhotos.splice(index, 1)[0]);
    drawPhotos();
};

let chooseProof = (input) => {
    let file = input.files[0];
    if (!file) return;
    let problem = !/^(image\/(jpeg|png)|application\/pdf)$/.test(file.type) ? "Upload a JPG, PNG or PDF file." : file.size > 5 * 1024 * 1024 ? "The file must be 5 MB or smaller." : "";
    if (!setError("proofFile", problem)) return (input.value = "");
    formProof = { type: document.getElementById("proofType").value, fileName: file.name, status: "Not checked" };
    drawProof();
};

let drawProof = () => {
    document.getElementById("currentProof").innerHTML = formProof ? `<div class="flex flex-wrap items-center gap-3 bg-slate-50 rounded-xl p-3"><i class="fa-regular fa-file-lines text-xl text-cyan-800"></i><span class="text-sm"><strong>Current file:</strong> ${escapeHtml(formProof.fileName)}</span>${statusBadge(formProof.status)}</div>` : "";
};

let saveListing = (event) => {
    event.preventDefault();
    let radio = (name) => document.querySelector(`[name=${name}]:checked`)?.value || "";
    let total = Number(document.getElementById("lTotal").value);
    let valid = validateForm({
        lName: rules.required, lDescription: (v) => v.trim().length >= 20 ? "" : "Write at least 20 characters", lTownship: (v) => v ? "" : "Choose a township",
        lStreet: rules.required, lHouse: rules.required, lRent: (v) => Number(v) > 0 ? "" : "Enter the monthly rent in Kyat",
        lTotal: (v) => Number(v) > 0 ? "" : "Enter the total number of rooms",
        lAvailable: (v) => v === "" ? "Enter the number of available rooms" : Number(v) < 0 ? "Can't be negative" : Number(v) > total ? "Can't be more than total rooms (" + total + ")" : "",
        proofType: (v) => v ? "" : "Choose the type of document"
    });
    let near = [...document.querySelectorAll("[name=lUniversity]:checked")].map((c) => c.value);
    valid = setError("lType", radio("lType") ? "" : "Choose apartment or hostel") && valid;
    valid = setError("lGender", radio("lGender") ? "" : "Choose a gender preference") && valid;
    valid = setError("lFurnished", radio("lFurnished") ? "" : "Choose the furnished status") && valid;
    valid = setError("lUniversities", near.length > 3 ? "Choose up to 3 universities" : "") && valid;
    valid = setError("photo", formPhotos.length ? "" : "Add at least one photo") && valid;
    valid = setError("proofFile", formProof ? "" : "Upload your ownership proof. Listings can't be approved without it.") && valid;
    if (!valid) return showToast("Please fix the highlighted fields.");
    let available = Number(document.getElementById("lAvailable").value);
    let chosenAvailability = document.getElementById("lAvailability").value;
    let data = {
        name: document.getElementById("lName").value.trim(), type: radio("lType"), description: document.getElementById("lDescription").value.trim(),
        township: document.getElementById("lTownship").value, street: document.getElementById("lStreet").value.trim(), house: document.getElementById("lHouse").value.trim(),
        rent: Number(document.getElementById("lRent").value), totalRooms: total, availableRooms: available,
        availability: available == 0 && chosenAvailability == "Available" ? "Full" : chosenAvailability, gender: radio("lGender"), furnished: radio("lFurnished"),
        nearUniversities: near, photos: formPhotos, photo: formPhotos[0].photo, verification: "Pending", reason: "",
        proof: { ...formProof, type: document.getElementById("proofType").value }
    };
    if (editingId) Object.assign(listingById(editingId), data);
    else appData.listings.push({ ...data, id: appData.nextListingId++, owner: getUser().key, rating: 0, reviewCount: 0, created: todayIso(), takenDates: [] });
    try {
        saveData();
    } catch (error) {
        return showToast("The photos are too large to keep in this browser. Remove some photos and try again.");
    }
    sessionStorage.setItem("flash", editingId ? `Changes saved. "${escapeHtml(data.name)}" is waiting for administrator approval.` : `"${escapeHtml(data.name)}" and its ownership proof were sent for checking.`);
    location.href = url("src/views/owner/listings.html");
};

let ownerRequestTab = "Pending";

let loadOwnerRequests = () => {
    document.getElementById("requestListing").innerHTML = `<option value="">All listings</option>` + myListings().map((l) => `<option value="${l.id}">${escapeHtml(l.name)}</option>`).join("");
    drawOwnerRequests();
};

let drawOwnerRequests = () => {
    let all = myRequests();
    let listingFilter = document.getElementById("requestListing").value;
    let count = (s) => s == "All" ? all.length : all.filter((b) => b.status == s).length;
    document.getElementById("ownerRequestTabs").innerHTML = ["Pending", "Approved", "Declined", "Cancelled", "All"].map((s) => `<button onclick="ownerRequestTab = '${s}'; drawOwnerRequests()" class="tab ${s == ownerRequestTab ? "active" : ""}">${s} (${count(s)})</button>`).join("");
    let list = all.filter((b) => (ownerRequestTab == "All" || b.status == ownerRequestTab) && (!listingFilter || b.listing == listingFilter));
    document.getElementById("ownerRequestList").innerHTML = list.length ? list.map((b) => {
        let l = listingById(b.listing);
        let student = studentByName(b.student);
        let dateNote = b.status == "Pending" && dateStatus(l, b.date) != "open" ? ' <span class="text-sm text-red-700">(date now taken)</span>' : "";
        let actions = b.status == "Pending" ? `<div id="actions-${b.id}" class="flex flex-wrap gap-2 mt-4"><button onclick="showApprove('${b.id}')" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i> Approve</button><button onclick="declineRequest('${b.id}')" class="btn btn-danger btn-sm"><i class="fa-solid fa-xmark"></i> Decline</button></div>
            <div id="approve-${b.id}" class="hidden mt-4 bg-slate-50 rounded-xl p-4"><label for="response-${b.id}" class="label">Response message to ${escapeHtml(b.student.split(" ")[0])} (optional)</label><textarea id="response-${b.id}" rows="2" class="input mb-3">Your booking for ${formatDate(b.date, true)} is confirmed. Please visit on Saturday between 9 am and 12 pm.</textarea><div class="flex gap-2"><button onclick="approveRequest('${b.id}')" class="btn btn-success btn-sm">Confirm approval</button><button onclick="hideApprove('${b.id}')" class="btn btn-light btn-sm">Back</button></div></div>` : "";
        return `<article class="panel"><div class="flex flex-wrap justify-between gap-3"><div class="flex gap-3"><span class="avatar">${initials(b.student)}</span><div><h2 class="font-bold">${escapeHtml(b.student)}</h2><p class="text-sm text-gray-500"><i class="fa-solid fa-phone"></i> ${student.phone} · ${b.id} · requested ${formatDate(b.requested)}</p></div></div>${statusBadge(b.status)}</div>
            <dl class="grid sm:grid-cols-4 gap-2 text-sm mt-4"><dt class="text-gray-500 font-semibold">Listing</dt><dd>${escapeHtml(l.name)}</dd><dt class="text-gray-500 font-semibold">Booking date</dt><dd>${formatDate(b.date)}${dateNote}</dd></dl>
            ${b.message ? `<p class="mt-3 bg-slate-50 rounded-xl px-4 py-3"><span class="block text-sm font-semibold text-gray-500">Message</span>${escapeHtml(b.message)}</p>` : '<p class="text-sm text-gray-500 mt-3">No message.</p>'}
            ${b.response ? `<p class="text-sm mt-3"><strong>Your response:</strong> ${escapeHtml(b.response)}</p>` : ""}${actions}</article>`;
    }).join("") : emptyState("fa-envelope-open-text", ownerRequestTab == "Pending" ? "No new booking requests" : "No " + ownerRequestTab.toLowerCase() + " requests", "Requests from students for your listings appear here.");
};

let showApprove = (id) => {
    document.getElementById("actions-" + id).classList.add("hidden");
    document.getElementById("approve-" + id).classList.remove("hidden");
};

let hideApprove = (id) => {
    document.getElementById("actions-" + id).classList.remove("hidden");
    document.getElementById("approve-" + id).classList.add("hidden");
};

let approveRequest = (id) => {
    let booking = appData.bookings.find((b) => b.id == id);
    if (dateStatus(listingById(booking.listing), booking.date) != "open") return showToast("This date is already taken. Decline the request or ask the student for another date.");
    booking.status = "Approved";
    booking.response = document.getElementById("response-" + id).value.trim();
    saveData();
    renderPortal(getUser());
    drawOwnerRequests();
    showToast(`<i class="fa-solid fa-circle-check"></i> Approved. ${formatDate(booking.date, true)} is now shown as Booked.`);
};

let declineRequest = (id) => {
    let booking = appData.bookings.find((b) => b.id == id);
    confirmBox(`Decline ${booking.student}'s request?`, "The student will see that the request was declined.", "Decline request", () => {
        booking.status = "Declined";
        booking.response = "Sorry, this booking date is not available.";
        saveData();
        renderPortal(getUser());
        drawOwnerRequests();
        showToast("Request declined.");
    });
};

let dateListing = null;

let loadBookingDates = () => {
    let listings = myListings();
    if (!listings.length) {
        document.querySelector("main").innerHTML = emptyState("fa-calendar-days", "No listings yet", "Add a listing first, then manage its booking dates here.", `<a href="${url("src/views/owner/add-listing.html")}" class="btn btn-primary">Add listing</a>`);
        return;
    }
    dateListing = listings.find((l) => l.id == getParam("id")) || listings[0];
    document.getElementById("dateListing").innerHTML = listings.map((l) => `<option value="${l.id}" ${l.id == dateListing.id ? "selected" : ""}>${escapeHtml(l.name)}</option>`).join("");
    openCalendar("ownerCalendar", dateListing.id, "owner");
    drawTakenDates();
};

let toggleTakenDate = (iso) => {
    let taken = dateListing.takenDates;
    if (taken.includes(iso)) dateListing.takenDates = taken.filter((d) => d != iso);
    else taken.push(iso);
    saveData();
    renderCalendar();
    drawTakenDates();
    showToast(formatDate(iso, true) + (dateListing.takenDates.includes(iso) ? " is now marked Taken." : " is available again."));
};

let drawTakenDates = () => {
    let l = dateListing;
    let approved = appData.bookings.filter((b) => b.listing == l.id && b.status == "Approved").map((b) => b.date);
    let upcoming = [...new Set([...l.takenDates, ...approved])].filter((d) => d > todayIso()).sort();
    let rows = upcoming.map((d) => `<li class="flex items-center justify-between gap-2 px-5 py-3 border-t border-gray-100"><span>${formatDate(d, true)}</span>${dateStatus(l, d) == "booked" ? statusBadge("Booked") : `<span class="flex items-center gap-2">${statusBadge("Taken")}<button onclick="toggleTakenDate('${d}')" class="btn btn-light btn-sm">Make available</button></span>`}</li>`).join("");
    document.getElementById("takenDateList").innerHTML = `<div class="table-card"><div class="card-head"><h2>Upcoming taken dates</h2><span class="text-sm text-gray-500">${escapeHtml(l.name)}</span></div>${upcoming.length ? `<ul>${rows}</ul>` : '<p class="text-gray-500 p-5">All dates are available.</p>'}</div>`;
};

let payPlan = "";
let payScreenshot = "";

let loadSubscription = () => {
    let mine = appData.subscriptions.filter((s) => s.owner == getUser().key);
    let active = mine.find((s) => s.status == "Active");
    let pending = mine.find((s) => s.status == "Pending");
    let plan = active && planArr.find((p) => p.name == active.plan);
    document.getElementById("currentPlan").innerHTML = active ? `<div class="flex justify-between items-start"><div><p class="text-sm font-semibold text-gray-500">Current plan</p><h2 class="text-3xl font-bold">${active.plan}</h2></div>${statusBadge("Active")}</div>
        <dl class="grid grid-cols-2 gap-y-2 mt-4"><dt class="text-gray-500">Start date</dt><dd>${formatDate(active.start, true)}</dd><dt class="text-gray-500">End date</dt><dd>${formatDate(active.end, true)}</dd><dt class="text-gray-500">Listings used</dt><dd>${myListings().length} of ${plan.maxText}</dd></dl>` : `<h2 class="text-xl font-bold">No active plan</h2><p class="text-gray-500">Choose a plan below so your listings can be shown to students.</p>`;
    document.getElementById("pendingNote").innerHTML = pending ? `<div class="alert alert-warning text-sm mt-4"><i class="fa-solid fa-hourglass-half mt-1"></i><p><strong>${pending.plan} plan:</strong> your screenshot was sent on ${formatDate(pending.requested)} and is waiting for the administrator to check it.</p></div>` : "";
    document.getElementById("ownerPlanCards").innerHTML = planCards((p) => pending ? `<button class="btn btn-light w-full mt-auto" disabled>Waiting for payment check</button>` : `<button onclick="openPayModal('${p.name}')" class="btn ${p.featured ? "btn-primary" : "btn-outline"} w-full mt-auto">Get plan</button>`);
    let rows = mine.map((s) => `<tr><td class="font-semibold">${s.plan}</td><td class="whitespace-nowrap">${formatDate(s.requested)}</td><td class="whitespace-nowrap">${formatDate(s.start)}</td><td class="whitespace-nowrap">${formatDate(s.end)}</td><td>X,XXX Ks</td><td>${statusBadge(s.status)}</td><td>${statusBadge(s.payment)}${s.reason ? `<p class="text-sm text-red-700 mt-1">${escapeHtml(s.reason)}</p>` : ""}</td><td class="text-right">${s.screenshot ? `<button onclick="viewScreenshot(${s.id})" class="btn btn-light btn-sm">View</button>` : "—"}</td></tr>`).join("");
    document.getElementById("subscriptionHistory").innerHTML = tableCard("Subscription history", ["Plan", "Requested", "Start date", "End date", "Price", "Status", "Payment", "Screenshot"], rows);
    if (getParam("plan") && !pending) openPayModal(getParam("plan"));
};

let openPayModal = (planName) => {
    let plan = planArr.find((p) => p.name == planName);
    if (!plan) return;
    payPlan = plan.name;
    payScreenshot = "";
    document.getElementById("payTitle").textContent = "Get the " + plan.name + " plan";
    document.getElementById("payPlan").innerHTML = `<div class="flex justify-between"><span>${plan.name} plan · ${plan.months} ${plan.months == 1 ? "month" : "months"}</span><strong>X,XXX Ks</strong></div>`;
    document.getElementById("payFile").value = "";
    document.getElementById("payReference").value = "";
    document.getElementById("payPreview").innerHTML = "";
    setError("payFile", "");
    openModal("payModal");
};

let previewPayment = (input) => {
    let file = input.files[0];
    if (!file) return;
    let problem = !/^image\/(jpeg|png)$/.test(file.type) ? "Upload a JPG or PNG screenshot of the transaction." : file.size > 2 * 1024 * 1024 ? "The screenshot must be 2 MB or smaller." : "";
    if (!setError("payFile", problem)) return (input.value = "");
    resizeImage(file, (dataUrl) => {
        payScreenshot = dataUrl;
        document.getElementById("payPreview").innerHTML = `<img src="${dataUrl}" alt="Your transaction screenshot" class="mt-3 max-h-56 rounded-xl border border-gray-200">`;
    });
};

let sendPayment = (event) => {
    event.preventDefault();
    if (!setError("payFile", payScreenshot ? "" : "Upload the screenshot so the administrator can check your payment.")) return;
    appData.subscriptions.unshift({ id: Date.now(), owner: getUser().key, plan: payPlan, requested: todayIso(), start: "", end: "", status: "Pending", payment: "Checking", screenshot: payScreenshot, reference: document.getElementById("payReference").value.trim(), reason: "" });
    saveData();
    closeModal("payModal");
    history.replaceState(null, "", location.pathname);
    loadSubscription();
    showToast(`<i class="fa-solid fa-circle-check"></i> Screenshot sent. The ${payPlan} plan starts after the administrator checks your payment.`);
};

let viewScreenshot = (id) => {
    let s = appData.subscriptions.find((x) => x.id == id);
    let image = s.screenshot.startsWith("data:") ? s.screenshot : sampleDocument("Transfer successful", ["From: " + me().name, "To: Hostel Finder admin (placeholder)", "Amount: X,XXX Ks · " + s.plan + " plan", "Transaction ID: " + (s.reference || "not given")], "PAID");
    viewFile("Transaction screenshot", image);
};

let loadOwnerProfile = () => {
    let owner = me();
    document.getElementById("profileAvatar").textContent = initials(owner.name);
    document.getElementById("profileName").textContent = owner.name;
    document.getElementById("profileSince").textContent = "Property owner · since " + formatDate(owner.joined);
    document.getElementById("pName").value = owner.name;
    document.getElementById("pPhone").value = owner.phone;
    document.getElementById("pEmail").value = owner.email;
    let notes = { Approved: "Verified by an administrator. Students see a \"Verified owner\" badge on your listings.", Pending: "An administrator is checking your details. Your listings are shown to students after verification.", Rejected: "Your verification was rejected: " + escapeHtml(owner.reason || "no reason given") + ". Update your details and contact the administrator." };
    document.getElementById("verificationStatus").innerHTML = statusBadge(owner.verification) + `<p class="text-sm text-gray-500 mt-2">${notes[owner.verification]}</p>`;
};

let saveOwnerProfile = (event) => {
    event.preventDefault();
    if (!validateForm({ pName: rules.name, pPhone: rules.phone })) return;
    let owner = me();
    owner.name = document.getElementById("pName").value.trim();
    owner.phone = document.getElementById("pPhone").value.trim();
    saveData();
    let user = getUser();
    user.name = owner.name;
    localStorage.setItem("currentUser", JSON.stringify(user));
    renderPortal(user);
    loadOwnerProfile();
    showToast(`<i class="fa-solid fa-circle-check"></i> Profile updated.`);
};

let adminStat = (icon, label, value, note, tone, link) => `<a href="${url(link)}" class="stat-card"><span class="stat-icon ${tone}"><i class="fa-solid ${icon}"></i></span><div><p class="stat-label">${label}</p><p class="stat-value">${value}</p><p class="stat-note">${note}</p></div></a>`;

let barChart = (pairs) => {
    let max = Math.max(1, ...pairs.map((p) => p[1]));
    return pairs.map(([label, value]) => `<div class="flex items-center gap-3 text-sm"><span class="w-36 truncate">${label}</span><div class="bar-track"><div class="bar-fill" style="width:${value / max * 100}%"></div></div><span class="w-6 font-semibold text-right">${value}</span></div>`).join("");
};

let refresh = () => {
    saveData();
    renderPortal(getUser());
};

let loadAdminDashboard = () => {
    let pendingListings = appData.listings.filter((l) => l.verification == "Pending").length;
    let pendingOwners = appData.owners.filter((o) => o.verification == "Pending").length;
    let pendingSubs = appData.subscriptions.filter((s) => s.status == "Pending").length;
    document.getElementById("overviewDate").textContent = "System overview · " + formatDate(todayIso(), true);
    document.getElementById("adminStats").innerHTML = adminStat("fa-graduation-cap", "Total students", appData.students.length, "Registered student accounts", "", "src/views/admin/users.html")
        + adminStat("fa-id-badge", "Total owners", appData.owners.length, pendingOwners ? pendingOwners + " waiting for verification" : "All verified", "", "src/views/admin/users.html")
        + adminStat("fa-building", "Total listings", appData.listings.length, appData.listings.filter(isPublic).length + " visible to students", "", "src/views/admin/listings.html")
        + adminStat("fa-hourglass-half", "Listings waiting for approval", pendingListings, "Check ownership proof", "amber", "src/views/admin/listings.html")
        + adminStat("fa-envelope-open-text", "Pending bookings", appData.bookings.filter((b) => b.status == "Pending").length, "Owners approve or decline", "amber", "src/views/admin/bookings.html")
        + adminStat("fa-credit-card", "Active subscriptions", appData.subscriptions.filter((s) => s.status == "Active").length, pendingSubs + " waiting for payment check", "green", "src/views/admin/subscriptions.html");
    let approved = appData.listings.filter((l) => l.verification == "Approved");
    document.getElementById("townshipChart").innerHTML = barChart(appData.townships.map((t) => [t.name, approved.filter((l) => l.township == t.name).length]).sort((a, b) => b[1] - a[1]));
    let signups = [12, 20, 26, 18, 34, 41].map((students, i) => {
        let date = new Date();
        date.setMonth(date.getMonth() - 5 + i);
        return [monthShort[date.getMonth()], students, [2, 4, 3, 5, 6, 4][i]];
    });
    document.getElementById("signupChart").innerHTML = `<div class="col-chart">${signups.map(([m, s, o]) => `<div class="col-group" title="${m}: ${s} students, ${o} owners"><div class="col-bar bg-cyan-800" style="height:${s / 41 * 100}%"></div><div class="col-bar bg-amber-400" style="height:${o / 41 * 100}%"></div></div>`).join("")}</div><div class="flex gap-4 mt-2 text-sm text-gray-500">${signups.map((x) => `<span class="flex-1 text-center">${x[0]}</span>`).join("")}</div>`;
    let item = (text, count, link) => `<a href="${url(link)}" class="flex items-center justify-between px-5 py-4 hover:bg-slate-50">${text} ${statusBadge(count ? "Pending" : "Completed", String(count))}</a>`;
    document.getElementById("attentionList").innerHTML = item("Listings waiting for approval", pendingListings, "src/views/admin/listings.html") + item("Owners waiting for verification", pendingOwners, "src/views/admin/users.html") + item("Subscriptions waiting for payment check", pendingSubs, "src/views/admin/subscriptions.html");
};

let userTab = "Students";

let loadUsers = () => {
    document.getElementById("userTabs").innerHTML = ["Students", "Owners"].map((t) => `<button onclick="userTab = '${t}'; loadUsers()" class="tab ${t == userTab ? "active" : ""}">${t} (${t == "Students" ? appData.students.length : appData.owners.length})</button>`).join("");
    let tools = `<input id="userSearch" type="search" class="input !w-56 !py-2" placeholder="Search name or email" oninput="drawUserRows()">` + (userTab == "Students"
        ? `<select id="userFilter" class="input !w-auto !py-2" onchange="drawUserRows()"><option value="">All statuses</option><option>Active</option><option>Suspended</option></select>`
        : `<select id="userFilter" class="input !w-auto !py-2" onchange="drawUserRows()"><option value="">All verification</option><option>Pending</option><option>Approved</option><option>Rejected</option></select>`);
    let headers = userTab == "Students" ? ["Student", "Phone", "Gender", "Joined", "Status", "Actions"] : ["Owner", "Phone", "Listings", "Verification", "Account", "Actions"];
    document.getElementById("userTable").innerHTML = tableCard(userTab, headers, "", tools);
    drawUserRows();
};

let personCell = (p) => `<div class="flex items-center gap-3"><span class="avatar">${initials(p.name)}</span><div><p class="font-semibold">${escapeHtml(p.name)}</p><p class="text-sm text-gray-500">${p.email}</p></div></div>`;

let drawUserRows = () => {
    let search = document.getElementById("userSearch").value.toLowerCase();
    let filter = document.getElementById("userFilter").value;
    let rows;
    if (userTab == "Students") {
        rows = appData.students.filter((s) => (s.name + s.email).toLowerCase().includes(search) && (!filter || s.account == filter)).map((s) => `<tr><td>${personCell(s)}</td><td class="whitespace-nowrap">${s.phone}</td><td>${s.gender}</td><td class="whitespace-nowrap">${formatDate(s.joined)}</td><td>${statusBadge(s.account)}</td>
            <td class="text-right whitespace-nowrap"><button onclick="setStudentStatus('${s.key}')" class="btn btn-light btn-sm">${s.account == "Suspended" ? "Activate" : "Suspend"}</button> <button onclick="deleteStudent('${s.key}')" class="btn btn-danger btn-sm" title="Delete"><i class="fa-regular fa-trash-can"></i></button></td></tr>`).join("");
    } else {
        rows = appData.owners.filter((o) => (o.name + o.email).toLowerCase().includes(search) && (!filter || o.verification == filter)).map((o) => `<tr><td>${personCell(o)}</td><td class="whitespace-nowrap">${o.phone}</td><td>${appData.listings.filter((l) => l.owner == o.key).length}</td><td>${statusBadge(o.verification)}${o.reason ? `<p class="text-sm text-red-700 mt-1">${escapeHtml(o.reason)}</p>` : ""}</td><td>${statusBadge(o.account)}</td>
            <td class="text-right whitespace-nowrap">${o.verification == "Pending" ? `<button onclick="verifyOwner('${o.key}', true)" class="btn btn-success btn-sm">Verify</button> <button onclick="verifyOwner('${o.key}', false)" class="btn btn-danger btn-sm">Reject</button> ` : ""}<button onclick="setOwnerStatus('${o.key}')" class="btn btn-light btn-sm">${o.account == "Suspended" ? "Activate" : "Suspend"}</button></td></tr>`).join("");
    }
    document.querySelector("#userTable tbody").innerHTML = rows || `<tr><td colspan="6" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr>`;
};

let setStudentStatus = (key) => {
    let s = appData.students.find((x) => x.key == key);
    s.account = s.account == "Suspended" ? "Active" : "Suspended";
    refresh();
    drawUserRows();
    showToast(`${escapeHtml(s.name)} is now ${s.account.toLowerCase()}.`);
};

let deleteStudent = (key) => {
    let s = appData.students.find((x) => x.key == key);
    confirmBox(`Delete ${s.name}?`, "The student account, favourites and pending booking requests will be removed. This cannot be undone.", "Delete account", () => {
        appData.students = appData.students.filter((x) => x.key != key);
        appData.bookings.forEach((b) => { if (b.student == s.name && b.status == "Pending") b.status = "Cancelled"; });
        refresh();
        loadUsers();
        showToast("Student account deleted.");
    });
};

let verifyOwner = (key, approve) => {
    let o = ownerByKey(key);
    if (approve) {
        o.verification = "Approved";
        o.reason = "";
    } else {
        let reason = prompt("Reason for rejecting " + o.name + ":", "The phone number could not be confirmed.");
        if (!reason) return;
        o.verification = "Rejected";
        o.reason = reason;
    }
    refresh();
    drawUserRows();
    showToast(`${escapeHtml(o.name)} is ${approve ? "verified" : "rejected"}.`);
};

let setOwnerStatus = (key) => {
    let o = ownerByKey(key);
    o.account = o.account == "Suspended" ? "Active" : "Suspended";
    refresh();
    drawUserRows();
    showToast(`${escapeHtml(o.name)} is now ${o.account.toLowerCase()}.`);
};

let loadAdminListings = () => {
    let pending = appData.listings.filter((l) => l.verification == "Pending").length;
    document.getElementById("listingNote").textContent = (pending ? pending + (pending == 1 ? " listing is" : " listings are") + " waiting for verification. " : "Nothing waiting for verification. ") + "Check each listing against the owner's ownership proof before approving it.";
    let tools = `<input id="alSearch" type="search" class="input !w-56 !py-2" placeholder="Search listing or owner" oninput="drawAdminListingRows()">
        <select id="alStatus" class="input !w-auto !py-2" onchange="drawAdminListingRows()"><option value="">All statuses</option><option>Pending</option><option>Approved</option><option>Rejected</option></select>
        <select id="alTownship" class="input !w-auto !py-2" onchange="drawAdminListingRows()"><option value="">All townships</option>${appData.townships.map((t) => `<option>${t.name}</option>`).join("")}</select>`;
    document.getElementById("adminListingTable").innerHTML = tableCard("All listings", ["Listing", "Owner", "Township", "Ownership proof", "Listing status", "Actions"], "", tools);
    drawAdminListingRows();
};

let drawAdminListingRows = () => {
    let search = document.getElementById("alSearch").value.toLowerCase();
    let status = document.getElementById("alStatus").value;
    let township = document.getElementById("alTownship").value;
    let order = { Pending: 0, Rejected: 1, Approved: 2 };
    let list = appData.listings.filter((l) => (l.name + ownerOf(l).name).toLowerCase().includes(search) && (!status || l.verification == status) && (!township || l.township == township)).sort((a, b) => order[a.verification] - order[b.verification]);
    document.querySelector("#adminListingTable tbody").innerHTML = list.map((l) => `<tr>
        <td><div class="flex items-center gap-3 min-w-56">${thumbBox(l)}<div><p class="font-semibold">${escapeHtml(l.name)}</p><p class="text-sm text-gray-500">${l.type} · ${formatKs(l.rent)}</p></div></div></td>
        <td>${escapeHtml(ownerOf(l).name)}${ownerOf(l).verification != "Approved" ? '<p class="text-sm text-gray-500">Owner not verified</p>' : ""}</td><td>${l.township}</td>
        <td>${l.proof ? statusBadge(l.proof.status) : statusBadge("Missing")}</td><td>${statusBadge(l.verification)}${l.reason ? `<p class="text-sm text-red-700 mt-1">${escapeHtml(l.reason)}</p>` : ""}</td>
        <td class="text-right whitespace-nowrap"><button onclick="openVerify(${l.id})" class="btn ${l.verification == "Pending" ? "btn-primary" : "btn-light"} btn-sm">${l.verification == "Pending" ? '<i class="fa-solid fa-shield-halved"></i> Verify' : "Proof"}</button> <a href="${url("src/views/listings/details.html?id=" + l.id)}" class="btn btn-light btn-sm">View</a> <button onclick="removeListing(${l.id})" class="btn btn-danger btn-sm">Remove</button></td></tr>`).join("") || `<tr><td colspan="6" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr>`;
};

let verifyId = null;

let openVerify = (id) => {
    let l = listingById(id);
    let o = ownerOf(l);
    verifyId = id;
    document.getElementById("verifyTitle").textContent = (l.verification == "Pending" ? "Verify listing: " : "Ownership proof: ") + l.name;
    document.getElementById("verifyDetails").innerHTML = `<dl class="grid grid-cols-3 gap-y-2 text-sm"><dt class="text-gray-500">Owner</dt><dd class="col-span-2">${escapeHtml(o.name)} ${statusBadge(o.verification)}</dd><dt class="text-gray-500">Address</dt><dd class="col-span-2">${escapeHtml(l.house)}, ${escapeHtml(l.street)}, ${l.township}</dd><dt class="text-gray-500">Type</dt><dd class="col-span-2">${l.type}</dd><dt class="text-gray-500">Rent</dt><dd class="col-span-2">${formatKs(l.rent)} / month</dd><dt class="text-gray-500">Rooms</dt><dd class="col-span-2">${l.availableRooms} of ${l.totalRooms} free</dd><dt class="text-gray-500">Photos</dt><dd class="col-span-2">${l.photos.length}</dd></dl>
        <div class="alert alert-info text-sm mt-4"><i class="fa-solid fa-list-check mt-1"></i><p>Check that the name on the document matches the owner and the address matches the listing.</p></div>`;
    let doc = sampleDocument("Property ownership document", ["Property: " + l.house + ", " + l.street.slice(0, 30), "Township: " + l.township + ", Mandalay", "Name on document: " + o.name, "Document number: XXXX-XXXX"], "COPY");
    document.getElementById("verifyProof").innerHTML = l.proof ? `<img src="${doc}" alt="Ownership proof" class="rounded-xl border border-gray-200 w-full"><p class="text-sm text-gray-500 mt-2">${escapeHtml(l.proof.type)} · ${escapeHtml(l.proof.fileName)} · ${statusBadge(l.proof.status)}</p>` : `<p class="text-red-700">No ownership proof uploaded.</p>`;
    document.getElementById("rejectBox").classList.add("hidden");
    document.getElementById("rejectReason").value = "";
    document.getElementById("verifyActions").innerHTML = l.verification == "Pending"
        ? `<button onclick="closeModal('verifyModal')" class="btn btn-light">Close</button><button onclick="rejectListing()" class="btn btn-danger"><i class="fa-solid fa-xmark"></i> Reject</button><button onclick="approveListing()" class="btn btn-success"><i class="fa-solid fa-check"></i> Approve listing</button>`
        : `<button onclick="closeModal('verifyModal')" class="btn btn-light">Close</button>`;
    openModal("verifyModal");
};

let approveListing = () => {
    let l = listingById(verifyId);
    l.verification = "Approved";
    l.reason = "";
    l.proof.status = "Verified";
    refresh();
    closeModal("verifyModal");
    loadAdminListings();
    showToast(`<i class="fa-solid fa-circle-check"></i> "${escapeHtml(l.name)}" is approved${isPublic(l) ? " and visible to students" : ""}.`);
};

let rejectListing = () => {
    let box = document.getElementById("rejectBox");
    if (box.classList.contains("hidden")) {
        box.classList.remove("hidden");
        return document.getElementById("rejectReason").focus();
    }
    if (!validateForm({ rejectReason: (v) => v.trim() ? "" : "Tell the owner why the listing was rejected" })) return;
    let l = listingById(verifyId);
    l.verification = "Rejected";
    l.reason = document.getElementById("rejectReason").value.trim();
    l.proof.status = "Rejected";
    refresh();
    closeModal("verifyModal");
    loadAdminListings();
    showToast(`"${escapeHtml(l.name)}" was rejected. The owner can see the reason.`);
};

let removeListing = (id) => {
    let l = listingById(id);
    confirmBox(`Remove "${l.name}"?`, "The listing will be removed from the website and pending booking requests will be cancelled.", "Remove listing", () => {
        appData.bookings.forEach((b) => { if (b.listing == id && b.status == "Pending") b.status = "Cancelled"; });
        appData.listings = appData.listings.filter((x) => x.id != id);
        refresh();
        loadAdminListings();
        showToast("Listing removed.");
    });
};

let selectedBooking = null;

let loadAdminBookings = () => {
    let tools = `<input id="abSearch" type="search" class="input !w-56 !py-2" placeholder="Search student or listing" oninput="drawAdminBookings()"><select id="abStatus" class="input !w-auto !py-2" onchange="drawAdminBookings()"><option value="">All statuses</option><option>Pending</option><option>Approved</option><option>Declined</option><option>Cancelled</option></select>`;
    document.getElementById("adminBookingTable").innerHTML = tableCard("Booking requests", ["ID", "Student", "Listing", "Requested", "Status", "Actions"], "", tools);
    drawAdminBookings();
};

let drawAdminBookings = () => {
    let search = document.getElementById("abSearch").value.toLowerCase();
    let status = document.getElementById("abStatus").value;
    let list = appData.bookings.filter((b) => (b.student + (listingById(b.listing)?.name || "")).toLowerCase().includes(search) && (!status || b.status == status));
    if (!selectedBooking || !list.some((b) => b.id == selectedBooking)) selectedBooking = list[0]?.id;
    document.querySelector("#adminBookingTable tbody").innerHTML = list.map((b) => `<tr class="${b.id == selectedBooking ? "selected" : ""}"><td class="font-semibold">${b.id}</td><td>${escapeHtml(b.student)}</td><td>${escapeHtml(listingById(b.listing)?.name || "Deleted listing")}</td><td class="whitespace-nowrap">${formatDate(b.requested)}</td><td>${statusBadge(b.status)}</td><td class="text-right"><button onclick="selectedBooking = '${b.id}'; drawAdminBookings()" class="btn btn-light btn-sm">Details</button></td></tr>`).join("") || `<tr><td colspan="6" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr>`;
    let b = appData.bookings.find((x) => x.id == selectedBooking);
    if (!b) return (document.getElementById("bookingDetails").innerHTML = '<p class="text-gray-500">Choose a booking to see its details.</p>');
    let l = listingById(b.listing);
    let o = l ? ownerOf(l) : null;
    document.getElementById("bookingDetails").innerHTML = `<div class="flex items-center justify-between mb-4"><h2 class="font-bold">Booking ${b.id}</h2>${statusBadge(b.status)}</div>
        <dl class="text-sm space-y-3"><div><dt class="text-gray-500 font-semibold">Student</dt><dd>${escapeHtml(b.student)} · ${studentByName(b.student).phone}</dd></div><div><dt class="text-gray-500 font-semibold">Listing</dt><dd>${l ? escapeHtml(l.name) + ", " + l.township : "Deleted listing"}</dd></div>${o ? `<div><dt class="text-gray-500 font-semibold">Owner</dt><dd>${escapeHtml(o.name)} · ${o.phone}</dd></div>` : ""}
        <div><dt class="text-gray-500 font-semibold">Requested on</dt><dd>${formatDate(b.requested, true)}</dd></div><div><dt class="text-gray-500 font-semibold">Booking date</dt><dd>${formatDate(b.date, true)}</dd></div>
        <div><dt class="text-gray-500 font-semibold">Student's message</dt><dd class="bg-slate-50 rounded-xl p-3">${escapeHtml(b.message) || "No message."}</dd></div><div><dt class="text-gray-500 font-semibold">Owner's response</dt><dd class="bg-slate-50 rounded-xl p-3">${escapeHtml(b.response) || "No response yet."}</dd></div></dl>
        <p class="text-sm text-gray-500 mt-4">Admins can view bookings. Owners approve or decline them.</p>`;
};

let loadAdminReviews = () => {
    let tools = `<input id="arSearch" type="search" class="input !w-48 !py-2" placeholder="Search reviews" oninput="drawAdminReviews()"><select id="arStatus" class="input !w-auto !py-2" onchange="drawAdminReviews()"><option value="">All statuses</option><option>Visible</option><option>Hidden</option></select><select id="arRating" class="input !w-auto !py-2" onchange="drawAdminReviews()"><option value="">All ratings</option>${[5, 4, 3, 2, 1].map((n) => `<option value="${n}">${n} ${n == 1 ? "star" : "stars"}</option>`).join("")}</select>`;
    document.getElementById("adminReviewTable").innerHTML = tableCard("All reviews", ["Review", "Rating", "Student", "Listing", "Status", "Actions"], "", tools);
    drawAdminReviews();
};

let drawAdminReviews = () => {
    let search = document.getElementById("arSearch").value.toLowerCase();
    let status = document.getElementById("arStatus").value;
    let rating = document.getElementById("arRating").value;
    let list = appData.reviews.filter((r) => (r.title + r.comment + r.student).toLowerCase().includes(search) && (!status || r.status == status) && (!rating || r.rating == rating));
    document.querySelector("#adminReviewTable tbody").innerHTML = list.map((r) => `<tr><td class="min-w-64 max-w-md"><p class="font-semibold">${escapeHtml(r.title)}</p><p class="text-sm text-gray-500">${escapeHtml(r.comment)}</p></td><td>${starRow(r.rating)}</td><td>${escapeHtml(r.student)}</td><td>${escapeHtml(listingById(r.listing)?.name || "Deleted listing")}</td><td>${statusBadge(r.status)}</td>
        <td class="text-right whitespace-nowrap"><button onclick="toggleReview(${r.id})" class="btn btn-light btn-sm">${r.status == "Hidden" ? "Show" : "Hide"}</button> <button onclick="deleteReview(${r.id})" class="btn btn-danger btn-sm">Delete</button></td></tr>`).join("") || `<tr><td colspan="6" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr>`;
};

let toggleReview = (id) => {
    let r = appData.reviews.find((x) => x.id == id);
    r.status = r.status == "Hidden" ? "Visible" : "Hidden";
    refresh();
    drawAdminReviews();
    showToast(`Review is now ${r.status.toLowerCase()}.`);
};

let deleteReview = (id) => {
    confirmBox("Delete this review?", "The review will be removed for good. This cannot be undone.", "Delete review", () => {
        appData.reviews = appData.reviews.filter((x) => x.id != id);
        refresh();
        drawAdminReviews();
        showToast("Review deleted.");
    });
};

let loadAdminSubscriptions = () => {
    let tools = `<select id="asStatus" class="input !w-auto !py-2" onchange="drawAdminSubs()"><option value="">All statuses</option><option>Pending</option><option>Active</option><option>Expired</option></select><select id="asPayment" class="input !w-auto !py-2" onchange="drawAdminSubs()"><option value="">All payments</option><option value="Checking">Screenshot sent</option><option>Paid</option><option>Rejected</option></select>`;
    document.getElementById("adminSubTable").innerHTML = tableCard("Owner subscriptions", ["Owner", "Plan", "Requested", "Start", "End", "Price", "Status", "Payment", "Actions"], "", tools);
    drawAdminSubs();
    let planRows = planArr.map((p) => `<tr><td class="font-semibold">${p.name}</td><td>X,XXX Ks</td><td>${p.months} ${p.months == 1 ? "month" : "months"}</td><td>${p.maxListings || "Unlimited"}</td><td>${appData.subscriptions.filter((s) => s.plan == p.name && s.status == "Active").length}</td><td>${statusBadge("Active")}</td><td class="text-right"><button onclick="showToast('Editing plans will be added with the backend.')" class="btn btn-light btn-sm">Edit</button></td></tr>`).join("");
    document.getElementById("planTable").innerHTML = tableCard("Subscription plans", ["Plan", "Price", "Duration", "Max listings", "Active owners", "Status", "Actions"], planRows);
};

let drawAdminSubs = () => {
    let status = document.getElementById("asStatus").value;
    let payment = document.getElementById("asPayment").value;
    let list = appData.subscriptions.filter((s) => (!status || s.status == status) && (!payment || s.payment == payment));
    document.querySelector("#adminSubTable tbody").innerHTML = list.map((s) => `<tr><td class="font-semibold">${escapeHtml(ownerByKey(s.owner).name)}</td><td>${s.plan}</td><td class="whitespace-nowrap">${formatDate(s.requested)}</td><td class="whitespace-nowrap">${formatDate(s.start)}</td><td class="whitespace-nowrap">${formatDate(s.end)}</td><td>X,XXX Ks</td><td>${statusBadge(s.status)}</td><td>${statusBadge(s.payment)}${s.reason ? `<p class="text-sm text-red-700 mt-1">${escapeHtml(s.reason)}</p>` : ""}</td>
        <td class="text-right"><button onclick="checkScreenshot(${s.id})" class="btn ${s.payment == "Checking" ? "btn-primary" : "btn-light"} btn-sm">${s.payment == "Checking" ? '<i class="fa-solid fa-receipt"></i> Check screenshot' : "Screenshot"}</button></td></tr>`).join("") || `<tr><td colspan="9" class="text-center text-gray-500 py-8">Nothing matches these filters.</td></tr>`;
};

let checkScreenshot = (id) => {
    let s = appData.subscriptions.find((x) => x.id == id);
    let owner = ownerByKey(s.owner);
    let image = s.screenshot.startsWith("data:") ? s.screenshot : sampleDocument("Transfer successful", ["From: " + owner.name, "To: Hostel Finder admin (placeholder)", "Amount: X,XXX Ks · " + s.plan + " plan", "Transaction ID: " + (s.reference || "not given")], "PAID");
    let info = `<p class="text-sm text-gray-500 mb-3">${escapeHtml(owner.name)} · ${s.plan} plan · sent ${formatDate(s.requested)}${s.reference ? " · " + escapeHtml(s.reference) : ""}</p>`;
    let footer = s.payment == "Checking" ? `<button onclick="closeModal('fileModal')" class="btn btn-light">Close</button><button onclick="rejectPayment(${id})" class="btn btn-danger">Reject payment</button><button onclick="confirmPayment(${id})" class="btn btn-success"><i class="fa-solid fa-check"></i> Confirm payment</button>` : "";
    viewFile("Transaction screenshot", image, info, footer);
};

let confirmPayment = (id) => {
    let s = appData.subscriptions.find((x) => x.id == id);
    let plan = planArr.find((p) => p.name == s.plan);
    let end = new Date();
    end.setMonth(end.getMonth() + plan.months);
    appData.subscriptions.forEach((x) => { if (x.owner == s.owner && x.status == "Active") x.status = "Expired"; });
    s.status = "Active";
    s.payment = "Paid";
    s.start = todayIso();
    s.end = toIso(end);
    refresh();
    closeModal("fileModal");
    drawAdminSubs();
    showToast(`<i class="fa-solid fa-circle-check"></i> Payment confirmed. The ${s.plan} plan is active until ${formatDate(s.end, true)}.`);
};

let rejectPayment = (id) => {
    let reason = prompt("Reason for rejecting this payment:", "The amount on the screenshot does not match the plan price.");
    if (!reason) return;
    let s = appData.subscriptions.find((x) => x.id == id);
    s.status = "Expired";
    s.payment = "Rejected";
    s.reason = reason;
    refresh();
    closeModal("fileModal");
    drawAdminSubs();
    showToast("Payment rejected. The owner can see the reason.");
};

let loadSettings = () => {
    let typeRows = ["Apartment", "Hostel"].map((t) => `<tr><td class="font-semibold">${t}</td><td>${appData.listings.filter((l) => l.type == t).length}</td><td class="text-right"><button class="btn btn-danger btn-sm" disabled title="In use by listings">Delete</button></td></tr>`).join("");
    document.getElementById("typeTable").innerHTML = tableCard("Accommodation types", ["Type", "Listings", "Actions"], typeRows);
    let townshipRows = appData.townships.map((t, i) => {
        let count = appData.listings.filter((l) => l.township == t.name).length;
        return `<tr><td class="font-semibold">${escapeHtml(t.name)}</td><td>${count}</td><td>${statusBadge(t.active ? "Active" : "Hidden")}</td><td class="text-right whitespace-nowrap"><button onclick="toggleTownship(${i})" class="btn btn-light btn-sm">${t.active ? "Hide" : "Show"}</button> <button onclick="deleteTownship(${i})" class="btn btn-danger btn-sm" ${count ? `disabled title="Used by ${count} listings"` : ""}>Delete</button></td></tr>`;
    }).join("");
    document.getElementById("townshipTable").innerHTML = tableCard("Mandalay townships", ["Township", "Listings", "Shown in filters", "Actions"], townshipRows);
    let universityRows = appData.universities.map((u, i) => {
        let count = appData.listings.filter((l) => l.nearUniversities.includes(u.id)).length;
        return `<tr><td class="font-semibold">${escapeHtml(u.name)}</td><td>${escapeHtml(u.township)}</td><td>${count}</td><td>${statusBadge(u.active ? "Active" : "Hidden")}</td><td class="text-right whitespace-nowrap"><button onclick="toggleUniversity(${i})" class="btn btn-light btn-sm">${u.active ? "Hide" : "Show"}</button> <button onclick="deleteUniversity(${i})" class="btn btn-danger btn-sm" ${count ? `disabled title="Linked to ${count} listings"` : ""}>Delete</button></td></tr>`;
    }).join("");
    document.getElementById("universityTable").innerHTML = tableCard('Universities for the "Nearby university" filter', ["University", "Township", "Listings near it", "Shown in filters", "Actions"], universityRows);
};

let toggleTownship = (i) => {
    let t = appData.townships[i];
    t.active = !t.active;
    refresh();
    loadSettings();
    showToast(`${escapeHtml(t.name)} is ${t.active ? "shown in" : "hidden from"} search filters.`);
};

let deleteTownship = (i) => {
    let t = appData.townships[i];
    confirmBox(`Delete ${t.name}?`, "It will no longer appear in forms and filters.", "Delete township", () => {
        appData.townships.splice(i, 1);
        refresh();
        loadSettings();
        showToast("Township deleted.");
    });
};

let addTownship = (event) => {
    event.preventDefault();
    let valid = validateForm({ newTownship: (v) => !v.trim() ? "Enter a township name" : appData.townships.some((t) => t.name.toLowerCase() == v.trim().toLowerCase()) ? "This township already exists" : "" });
    if (!valid) return;
    let name = document.getElementById("newTownship").value.trim();
    appData.townships.push({ name, active: true });
    refresh();
    event.target.reset();
    loadSettings();
    showToast(`Added ${escapeHtml(name)}.`);
};

let toggleUniversity = (i) => {
    let u = appData.universities[i];
    u.active = !u.active;
    refresh();
    loadSettings();
    showToast(`${escapeHtml(u.name)} is ${u.active ? "shown in" : "hidden from"} the university filter.`);
};

let deleteUniversity = (i) => {
    let u = appData.universities[i];
    confirmBox(`Delete ${u.name}?`, "It will no longer appear in the listing form or the search filter.", "Delete university", () => {
        appData.universities.splice(i, 1);
        refresh();
        loadSettings();
        showToast("University deleted.");
    });
};

let addUniversity = (event) => {
    event.preventDefault();
    let valid = validateForm({
        newUniversity: (v) => !v.trim() ? "Enter the university name" : appData.universities.some((u) => u.name.toLowerCase() == v.trim().toLowerCase()) ? "This university already exists" : "",
        newUniversityTownship: (v) => v.trim() ? "" : "Enter the township"
    });
    if (!valid) return;
    let name = document.getElementById("newUniversity").value.trim();
    appData.universities.push({ id: "u" + Date.now(), name, township: document.getElementById("newUniversityTownship").value.trim(), active: true });
    refresh();
    event.target.reset();
    loadSettings();
    showToast(`Added ${escapeHtml(name)}.`);
};

let reportTitles = { listings: "Listings report", bookings: "Booking requests report", users: "Users report", subscriptions: "Subscriptions and payments report" };
let lastReport = null;

let inThisMonth = (iso) => iso && iso.slice(0, 7) == todayIso().slice(0, 7);

let generateReportData = (type, period) => {
    let keep = (iso) => period == "all" || inThisMonth(iso);
    if (type == "listings") {
        let rows = appData.listings.map((l) => [l.name, l.type, l.township, formatKs(l.rent), l.availableRooms + " / " + l.totalRooms, l.verification, l.availability]);
        return { head: ["Listing", "Type", "Township", "Rent", "Rooms free", "Verification", "Availability"], rows, chartTitle: "Listings by township", chart: appData.townships.map((t) => [t.name, appData.listings.filter((l) => l.township == t.name).length]),
            summary: [["Total listings", rows.length], ["Approved", appData.listings.filter((l) => l.verification == "Approved").length], ["Waiting for approval", appData.listings.filter((l) => l.verification == "Pending").length], ["Visible to students", appData.listings.filter(isPublic).length]] };
    }
    if (type == "bookings") {
        let list = appData.bookings.filter((b) => keep(b.requested));
        let byStatus = ["Pending", "Approved", "Declined", "Cancelled"].map((s) => [s, list.filter((b) => b.status == s).length]);
        return { head: ["ID", "Student", "Listing", "Requested", "Booking date", "Status"], rows: list.map((b) => [b.id, b.student, listingById(b.listing)?.name || "Deleted listing", formatDate(b.requested), formatDate(b.date), b.status]), chartTitle: "Requests by status", chart: byStatus, summary: [["Total requests", list.length], ...byStatus.slice(0, 3)] };
    }
    if (type == "users") {
        let people = appData.students.map((s) => [s.name, "Student", s.email, s.joined, s.account, "—"]).concat(appData.owners.map((o) => [o.name, "Property owner", o.email, o.joined, o.account, o.verification])).filter((r) => keep(r[3]));
        return { head: ["Name", "Role", "Email", "Joined", "Account", "Owner verification"], rows: people.map((r) => [r[0], r[1], r[2], formatDate(r[3]), r[4], r[5]]), chart: null,
            summary: [["Total users", people.length], ["Students", people.filter((r) => r[1] == "Student").length], ["Property owners", people.filter((r) => r[1] != "Student").length], ["Suspended", people.filter((r) => r[4] == "Suspended").length]] };
    }
    let subs = appData.subscriptions.filter((s) => keep(s.requested));
    return { head: ["Owner", "Plan", "Requested", "Start", "End", "Status", "Payment"], rows: subs.map((s) => [ownerByKey(s.owner).name, s.plan, formatDate(s.requested), formatDate(s.start), formatDate(s.end), s.status, s.payment == "Checking" ? "Screenshot sent" : s.payment]), chartTitle: "Subscriptions by plan", chart: planArr.map((p) => [p.name, subs.filter((s) => s.plan == p.name).length]),
        summary: [["Total subscriptions", subs.length], ["Active", subs.filter((s) => s.status == "Active").length], ["Waiting for payment check", subs.filter((s) => s.payment == "Checking").length], ["Paid", subs.filter((s) => s.payment == "Paid").length]] };
};

let loadReports = () => {
    reportTypeChanged();
    drawReport();
};

let reportTypeChanged = () => {
    document.getElementById("reportPeriod").disabled = document.getElementById("reportType").value == "listings";
};

let generateReport = (event) => {
    event.preventDefault();
    drawReport();
    showToast(`<i class="fa-solid fa-circle-check"></i> Report generated from the latest data.`);
};

let drawReport = () => {
    let type = document.getElementById("reportType").value;
    let period = type == "listings" ? "all" : document.getElementById("reportPeriod").value;
    let report = generateReportData(type, period);
    lastReport = { type, period, report };
    let badgeWords = ["Pending", "Approved", "Declined", "Cancelled", "Rejected", "Active", "Expired", "Suspended", "Available", "Full", "Unavailable", "Paid"];
    document.getElementById("reportSummary").innerHTML = `<div class="flex flex-wrap justify-between items-start gap-2 mb-4"><div><h2 class="text-lg font-bold">${reportTitles[type]}</h2><p class="text-sm text-gray-500">${period == "all" ? "All time" : "This month (" + monthLong[new Date().getMonth()] + ")"} · generated ${formatDate(todayIso(), true)} by ${escapeHtml(getUser().name)} · ${report.rows.length} records</p></div>${statusBadge("Completed", "Up to date")}</div>
        <div class="grid gap-3 grid-cols-2 lg:grid-cols-4">${report.summary.map(([k, v]) => `<div class="bg-slate-50 rounded-xl p-4"><p class="text-sm text-gray-500">${k}</p><p class="text-2xl font-extrabold">${v}</p></div>`).join("")}</div>
        ${report.chart ? `<h3 class="font-bold mt-6 mb-3">${report.chartTitle}</h3><div class="space-y-3 max-w-2xl">${barChart(report.chart)}</div>` : ""}`;
    let rows = report.rows.map((row) => `<tr>${row.map((cell, i) => `<td class="${i == 0 ? "font-semibold" : ""} whitespace-nowrap">${badgeWords.includes(cell) ? statusBadge(cell) : escapeHtml(cell)}</td>`).join("")}</tr>`).join("");
    document.getElementById("reportTable").innerHTML = tableCard("Report records", report.head, rows);
};

let toCsv = (report) => [report.head, ...report.rows].map((row) => row.map((cell) => `"${String(cell).replace(/"/g, '""')}"`).join(",")).join("\n");

let openExport = () => {
    let { type, period, report } = lastReport;
    let fileName = type + "-report-" + (period == "all" ? "all-time" : todayIso().slice(0, 7));
    let info = `<p class="text-sm text-gray-500 mb-4">Export the <strong>${reportTitles[type]}</strong> (${report.rows.length} records) so you can keep it or share it.</p>
        <fieldset class="mb-4"><legend class="label">Format</legend><label class="check"><input type="radio" name="exportFormat" value="csv" checked> CSV spreadsheet <span class="text-sm text-gray-500">(opens in Excel)</span></label><label class="check"><input type="radio" name="exportFormat" value="print"> PDF document <span class="text-sm text-gray-500">(print and save as PDF)</span></label></fieldset>
        <label for="csvPreview" class="label">Preview of ${fileName}.csv</label><textarea id="csvPreview" rows="6" class="input font-mono text-xs" readonly>${escapeHtml(toCsv(report))}</textarea>`;
    viewFile("Export system report", "", info, `<button onclick="closeModal('fileModal')" class="btn btn-light">Cancel</button><button onclick="exportReport('${fileName}')" class="btn btn-primary"><i class="fa-solid fa-download"></i> Export</button>`);
};

let exportReport = (fileName) => {
    let format = document.querySelector("[name=exportFormat]:checked").value;
    closeModal("fileModal");
    if (format == "print") return window.print();
    let link = document.createElement("a");
    link.href = URL.createObjectURL(new Blob([toCsv(lastReport.report)], { type: "text/csv" }));
    link.download = fileName + ".csv";
    link.click();
    showToast(`<i class="fa-solid fa-circle-check"></i> ${fileName}.csv downloaded.`);
};

let loadBackup = () => {
    let last = appData.backups[0];
    document.getElementById("lastBackup").innerHTML = `<span class="stat-icon green"><i class="fa-solid fa-shield-halved"></i></span><div><p class="stat-label">Last backup</p><p class="text-2xl font-bold">${formatDate(last.date, true)}, ${last.date.slice(11)}</p><p class="text-sm text-gray-500">${last.type} · Database and uploaded files · ${last.size}</p></div>`;
    document.getElementById("backupFrequency").value = appData.settings.backupFrequency;
    document.getElementById("backupKeep").value = appData.settings.backupKeep;
    let rows = appData.backups.map((b) => `<tr><td class="font-semibold whitespace-nowrap">${formatDate(b.date)}, ${b.date.slice(11)}</td><td>${b.type}</td><td>Database and uploaded files</td><td class="whitespace-nowrap">${b.size}</td><td>${statusBadge(b.status)}</td><td class="text-right"><button onclick="showToast('Downloading backup files will be added with the backend.')" class="btn btn-light btn-sm"><i class="fa-solid fa-download"></i> Download</button></td></tr>`).join("");
    document.getElementById("backupTable").innerHTML = tableCard("Backup history", ["Date", "Type", "Includes", "Size", "Status", "Actions"], rows);
};

let backupNow = () => {
    let button = document.getElementById("backupNowBtn");
    button.disabled = true;
    button.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Backing up...`;
    setTimeout(() => {
        let now = new Date();
        let size = (48.6 + Math.random()).toFixed(1) + " MB";
        appData.backups.unshift({ id: Date.now(), date: todayIso() + " " + String(now.getHours()).padStart(2, "0") + ":" + String(now.getMinutes()).padStart(2, "0"), type: "Manual", size, status: "Completed" });
        saveData();
        button.disabled = false;
        button.innerHTML = `<i class="fa-solid fa-database"></i> Back up now`;
        loadBackup();
        showToast(`<i class="fa-solid fa-circle-check"></i> Backup completed (${size}).`);
    }, 1200);
};

let saveBackupSettings = (event) => {
    event.preventDefault();
    appData.settings.backupFrequency = document.getElementById("backupFrequency").value;
    appData.settings.backupKeep = document.getElementById("backupKeep").value;
    saveData();
    showToast(`<i class="fa-solid fa-circle-check"></i> Backup settings saved.`);
};
