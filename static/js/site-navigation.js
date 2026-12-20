(function () {
    "use strict";

    const toggle = document.querySelector(".navbar-toggle");
    const collapse = document.getElementById("mainNavbar");
    const navbar = document.querySelector(".navbar.navbar-inverse");

    function setMenuOpen(isOpen) {
        if (!toggle || !collapse) {
            return;
        }

        collapse.classList.toggle("in", isOpen);
        toggle.classList.toggle("collapsed", !isOpen);
        toggle.setAttribute("aria-expanded", String(isOpen));
        toggle.setAttribute("aria-label", isOpen ? "Close site navigation" : "Open site navigation");
    }

    function closeDropdowns() {
        document.querySelectorAll(".site-primary-nav .dropdown.open").forEach(function (item) {
            item.classList.remove("open");
            const link = item.querySelector(":scope > .dropdown-toggle");
            if (link) {
                link.setAttribute("aria-expanded", "false");
            }
        });
    }

    function closeSiteNavigation() {
        closeDropdowns();
        setMenuOpen(false);
    }

    window.closeSiteNavigation = closeSiteNavigation;

    if (toggle && collapse) {
        toggle.addEventListener("click", function () {
            setMenuOpen(!collapse.classList.contains("in"));
        });
    }

    document.querySelectorAll(".site-primary-nav .dropdown-toggle").forEach(function (link) {
        link.setAttribute("aria-expanded", "false");
        link.addEventListener("click", function (event) {
            event.preventDefault();
            const item = link.closest(".dropdown");
            if (!item) {
                return;
            }

            const shouldOpen = !item.classList.contains("open");
            closeDropdowns();
            item.classList.toggle("open", shouldOpen);
            link.setAttribute("aria-expanded", String(shouldOpen));
        });
    });

    document.addEventListener("click", function (event) {
        const target = event.target instanceof Element ? event.target : null;
        const link = target ? target.closest("a[href]") : null;

        if (link) {
            try {
                const linkUrl = new URL(link.href, window.location.href);
                const sameDocument = linkUrl.origin === window.location.origin &&
                    linkUrl.pathname === window.location.pathname &&
                    linkUrl.search === window.location.search;
                const sectionId = decodeURIComponent(linkUrl.hash.slice(1));
                const section = sectionId ? document.getElementById(sectionId) : null;

                if (sameDocument && section && section.classList.contains("section") && typeof window.showSection === "function") {
                    event.preventDefault();
                    closeSiteNavigation();
                    window.showSection(sectionId);
                    return;
                }
            } catch (error) {
                // Let the browser handle invalid or non-section links normally.
            }

            if (collapse && collapse.contains(link) && collapse.classList.contains("in")) {
                closeSiteNavigation();
            }
        }

        if (navbar && !navbar.contains(event.target)) {
            closeSiteNavigation();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeSiteNavigation();
            if (toggle) {
                toggle.focus();
            }
        }
    });

    window.addEventListener("resize", function () {
        if (window.matchMedia("(min-width: 1200px)").matches) {
            closeSiteNavigation();
        }
    }, { passive: true });

    const prefetched = new Set();
    const saveData = navigator.connection && navigator.connection.saveData;

    function prefetchPage(link) {
        if (saveData || !link || link.target || link.hasAttribute("download")) {
            return;
        }

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.href);
        } catch (error) {
            return;
        }

        if (targetUrl.origin !== window.location.origin || (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) || prefetched.has(targetUrl.href)) {
            return;
        }

        prefetched.add(targetUrl.href);
        const hint = document.createElement("link");
        hint.rel = "prefetch";
        hint.href = targetUrl.href;
        document.head.appendChild(hint);
    }

    document.addEventListener("pointerover", function (event) {
        const target = event.target instanceof Element ? event.target : null;
        const link = target ? target.closest("a[href]") : null;
        if (link) {
            prefetchPage(link);
        }
    }, { passive: true });

    document.addEventListener("focusin", function (event) {
        const target = event.target instanceof Element ? event.target : null;
        const link = target ? target.closest("a[href]") : null;
        if (link) {
            prefetchPage(link);
        }
    });

    function renderHomeUpdates(updates, failed) {
        const container = document.getElementById("home-updates");
        if (!container) {
            return;
        }

        container.replaceChildren();
        const records = Array.isArray(updates) ? updates : [];

        if (records.length === 0) {
            const event = document.createElement("div");
            event.className = "reference-event";
            event.innerHTML = '<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span><div><small class="update-category">Local updates</small><h4></h4><p></p></div>';
            event.querySelector("h4").textContent = failed ? "College notices are temporarily unavailable" : "No notices published";
            event.querySelector("p").textContent = failed ? "Please check back later for college announcements." : "College announcements will appear here after they are added in the local admin area.";
            container.appendChild(event);
            return;
        }

        records.forEach(function (record) {
            const event = document.createElement("div");
            event.className = "reference-event";
            event.innerHTML = '<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span><div><small class="update-category"></small><h4></h4><p></p></div>';
            event.querySelector(".update-category").textContent = record.category || "News";
            event.querySelector("h4").textContent = record.title || "College update";
            event.querySelector("p").textContent = record.details || "";

            if (record.link_url) {
                try {
                    const noticeUrl = new URL(record.link_url, window.location.href);
                    if (noticeUrl.protocol === "http:" || noticeUrl.protocol === "https:") {
                        const link = document.createElement("a");
                        link.href = noticeUrl.href;
                        link.target = "_blank";
                        link.rel = "noopener";
                        link.textContent = "Open notice";
                        event.querySelector("div").appendChild(link);
                    }
                } catch (error) {
                    // Ignore malformed notice links while rendering text content.
                }
            }

            container.appendChild(event);
        });
    }

    function loadHomeSummary() {
        const summaryUrl = document.body.dataset.homeSummaryUrl;
        if (!summaryUrl) {
            return;
        }

        fetch(summaryUrl, {
            headers: { Accept: "application/json" },
            credentials: "same-origin"
        }).then(function (response) {
            if (!response.ok) {
                throw new Error("Homepage data is unavailable");
            }
            return response.json();
        }).then(function (data) {
            renderHomeUpdates(data.updates, false);
            const departmentSelect = document.getElementById("applicant-department");
            if (departmentSelect && Array.isArray(data.departments)) {
                data.departments.forEach(function (department) {
                    const option = document.createElement("option");
                    option.value = department.department_id;
                    option.textContent = department.department_name;
                    departmentSelect.appendChild(option);
                });
            }
        }).catch(function () {
            renderHomeUpdates([], true);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", loadHomeSummary, { once: true });
    } else {
        loadHomeSummary();
    }
}());
