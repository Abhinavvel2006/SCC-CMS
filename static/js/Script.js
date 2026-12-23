// user ui

function hideAllSections() {
    const sections = document.querySelectorAll('.section');
    sections.forEach(function (section) {
        section.classList.remove('active-section');
    });
}

function appUrl(path) {
    const base = (document.body && document.body.dataset.appBase) || "";
    return base.replace(/\/$/, "") + path;
}

function showSection(sectionId) {
    hideAllSections();
    const section = document.getElementById(sectionId);
    if (section) {
        section.classList.add('active-section');
        if (window.location.hash !== '#' + sectionId) {
            window.location.hash = sectionId;
        }
    }
    if (typeof window.closeSiteNavigation === 'function') {
        window.closeSiteNavigation();
    }
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

function goHome() {
    showSection('home');
}

function goAbout() {
    showSection('about');
}

function goAdmissions() {
    showSection('admissions');
}

function goPrograms() {
    showSection('programs');
}

function goContact() {
    showSection('contact');
}

document.addEventListener('DOMContentLoaded', function () {
    const requestedSection = window.location.hash ? window.location.hash.substring(1) : 'home';
    const initialSection = document.getElementById(requestedSection) ? requestedSection : 'home';
    showSection(initialSection);
});

window.addEventListener('hashchange', function () {
    const sectionId = window.location.hash.substring(1);
    const section = document.getElementById(sectionId);
    if (!section || !section.classList.contains('section')) {
        return;
    }

    hideAllSections();
    section.classList.add('active-section');
    window.scrollTo({ top: 0, behavior: 'auto' });
    if (typeof window.closeSiteNavigation === 'function') {
        window.closeSiteNavigation();
    }
});


// admin section
(function () {
    function resetAdminPageScroll() {
        if (!document.body || !document.body.classList.contains("admin-dashboard")) {
            return;
        }

        document.documentElement.scrollTop = 0;
        document.body.scrollTop = 0;
        window.scrollTo(0, 0);
    }

    if ("scrollRestoration" in window.history) {
        window.history.scrollRestoration = "manual";
    }

    document.addEventListener("DOMContentLoaded", function () {
        resetAdminPageScroll();
        window.requestAnimationFrame(resetAdminPageScroll);
        window.setTimeout(resetAdminPageScroll, 50);
    });

    window.addEventListener("pageshow", resetAdminPageScroll);
    window.addEventListener("beforeunload", function () {
        if (document.body && document.body.classList.contains("admin-dashboard")) {
            document.documentElement.scrollTop = 0;
            document.body.scrollTop = 0;
        }
    });

    var mobileSidebar = document.getElementById("mobileSidebarNav");

    var clearApplicantFilterButton =
        document.getElementById("clear-applicant-filter");

    var clearStudentFilterButton =
        document.getElementById("clear-student-filter");


    // Close mobile menu after navigation
    var navLinks = document.querySelectorAll(".nav-link");

    navLinks.forEach(function (link) {

        link.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                left: 0,
                behavior: "auto"
            });
            window.setTimeout(resetAdminPageScroll, 0);

            if (
                mobileSidebar &&
                mobileSidebar.classList.contains("in")
            ) {
                mobileSidebar.classList.remove("in");
            }

        });

    });

    // Clear applicant filter
    if (clearApplicantFilterButton) {

        clearApplicantFilterButton.addEventListener("click", function () {

            window.location.href = appUrl("/admin?section=application");

        });

    }

    // Clear student filter
    if (clearStudentFilterButton) {

        clearStudentFilterButton.addEventListener("click", function () {

            window.location.href = appUrl("/admin?section=all_student");

        });

    }

}());

//chatbot

document.addEventListener("DOMContentLoaded", function () {

    const chatbotButton = document.getElementById("chatbotButton");
    const chatbotWindow = document.getElementById("chatbotWindow");
    const chatbotClose = document.getElementById("chatbotClose");
    const chatbotInput = document.getElementById("chatbotInput");
    const chatbotSend = document.getElementById("chatbotSend");
    const chatbotMessages = document.getElementById("chatbotMessages");
    const chatOptions = document.querySelectorAll(".chat-option");

    if (!chatbotButton || !chatbotWindow || !chatbotClose || !chatbotInput || !chatbotSend || !chatbotMessages) {
        return;
    }

    chatbotButton.addEventListener("click", function () {
        chatbotWindow.style.display = "flex";
        chatbotInput.focus();
    });

    chatbotClose.addEventListener("click", function () {
        chatbotWindow.style.display = "none";
    });

    function addMessage(message, type) {
        const messageDiv = document.createElement("div");
        messageDiv.classList.add(type + "-message");
        messageDiv.textContent = message;
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    function sendMessage() {
        const message = chatbotInput.value.trim();
        if (message === "") {
            return;
        }

        addMessage(message, "user");
        chatbotInput.value = "";

        fetch(appUrl("/chat"), {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                message: message
            })
        })

            .then(response => response.json())
            .then(data => {
                addMessage(typeof data.reply === "string" ? data.reply : "Please try again.", "bot");
            })
            .catch(error => {
                console.error("Error:", error);
                addMessage(
                    "Sorry, something went wrong. Please try again.",
                    "bot"
                );
            });
    }

    chatbotSend.addEventListener("click", function () {
        sendMessage();
    });

    chatbotInput.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            sendMessage();
        }
    });

    chatOptions.forEach(function (button) {
        button.addEventListener("click", function () {
            const question = button.textContent.trim();
            chatbotInput.value = question;
            sendMessage();
        });
    });
});
