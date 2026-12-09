/**
 * Donetf Core SPA Engine (extracted & modernized from jtcdi's LogIn.js)
 * Preserves the signature global routing variables & $i / $v / Padala conventions.
 */

var $TheDir = "";
var $TheFile = "";
var $WhereToPlace = "";
var $DoNext = "";
var $TheData = "";
var $LoadedJS = "";
var $LoadedCSS = "";
var gIsLoggedIn = false;

function fEnsureCss(href) {
    if (!href || $LoadedCSS.split(/\s+/).includes(href)) return;
    const link = document.createElement("link");
    link.rel = "stylesheet";
    link.href = window.DON_DEV_MODE ? `${href}?v=${Date.now()}` : href;
    document.head.appendChild(link);
    $LoadedCSS = $LoadedCSS ? `${$LoadedCSS} ${href}` : href;
}

function fBrandClick() {
    if (gIsLoggedIn) {
        fPlsGoHome();
    } else {
        fLoadHomePage();
    }
}

/**
 * Get trimmed innerHTML of an element by ID.
 */
var $i = function (id) {
    const el = document.getElementById(id);
    return el ? el.innerHTML.trim() : "";
};

/**
 * Get trimmed input value by ID.
 * By default strips single quotes and `|` (Padala delimiter) and uppercases unless keepCase is true.
 */
var $v = function (id, keepCase = false) {
    const el = document.getElementById(id);
    if (!el) {
        console.warn("Missing input:", id);
        return "";
    }
    let val = (el.value || "").trim().replace(/'/g, "");
    if (val.includes("|")) {
        val = val.replace(/\|/g, "-");
    }
    return keepCase ? val : val.toUpperCase();
};

function fFootRemarks(msg) {
    const el = document.getElementById("idFootRemarks");
    if (el) el.innerHTML = msg;
}

function fOpenTheModal() {
    const m = document.getElementById("idNewModal");
    if (m) m.style.display = "block";
}

function fCloseTheModal() {
    const m = document.getElementById("idNewModal");
    if (m) m.style.display = "none";
}

function fResolveEndpointUrl(dir, file) {
    const cleanDir = (dir || "").replace(/^\/+|\/+$/g, "");
    if (!cleanDir) return "./" + file;
    if (cleanDir.startsWith("modules/")) {
        return "./" + cleanDir + "/" + file;
    }
    return "./modules/" + cleanDir + "/" + file;
}

/**
 * Core async dispatcher:
 * - Uses GET for static .html layout templates (works cleanly on php -S, Apache, Nginx)
 * - Uses POST with `Padala` payload for .php endpoints
 * Injects response into #$WhereToPlace, runs inline scripts, then triggers $DoNext.
 */
async function fFetchPageNow() {
    const baseUrl = fResolveEndpointUrl($TheDir, $TheFile);
    const isStaticHtml = ($TheFile || "").toLowerCase().endsWith(".html");
    const targetUrl = (isStaticHtml && window.DON_DEV_MODE) ? `${baseUrl}?v=${Date.now()}` : baseUrl;
    try {
        const fetchOpts = isStaticHtml
            ? { method: "GET" }
            : {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "Padala=" + encodeURIComponent($TheData || "")
            };

        const response = await fetch(targetUrl, fetchOpts);

        const text = await response.text();
        const targetEl = document.getElementById($WhereToPlace);

        if (response.ok) {
            if (targetEl) {
                targetEl.innerHTML = text;
                targetEl.querySelectorAll("script").forEach((oldScript) => {
                    if (!oldScript.parentNode) return;
                    const newScript = document.createElement("script");
                    Array.from(oldScript.attributes).forEach((attr) => {
                        newScript.setAttribute(attr.name, attr.value);
                    });
                    newScript.textContent = oldScript.textContent || oldScript.innerHTML;
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });
            }
            fThenDoFunction();
        } else {
            console.error(`Error ${response.status} from ${targetUrl}:`, text);
            if (targetEl) {
                targetEl.innerHTML = text || `<div class="w3-panel w3-pale-red w3-padding">Error ${response.status}</div>`;
            }
        }
    } catch (error) {
        console.error("Request failed:", error);
        fFootRemarks("Request failed: " + error.message);
    }
}

/**
 * Safely invokes the callback function named in $DoNext.
 */
function fThenDoFunction() {
    if (!$DoNext || $DoNext === "NA" || $DoNext === "Nothing") return;

    const fnName = $DoNext;
    $DoNext = ""; // Clear before running to prevent accidental loops
    if (typeof window[fnName] === "function") {
        setTimeout(() => window[fnName](), 1);
    } else {
        console.warn("Callback function not found:", fnName);
    }
}

/* ==========================================================================
   Home & Module Navigation (Lazy JS Loader)
   ========================================================================== */

function fLoadHomePage() {
    fSwitchFolder("Home");
}

function fPlsGoHome() {
    sessionStorage.removeItem("DONETF_ACTIVE_MODULE");
    $TheDir = "Auth";
    $TheFile = "UsersMenu.php";
    $WhereToPlace = "idMyBarMenu";
    $DoNext = "fLoadHomePage";
    $TheData = "";
    fFetchPageNow();
    fFootRemarks("Home");
}

function fSwitchFolder(moduleName) {
    if (!moduleName) return;
    if (gIsLoggedIn && moduleName !== "Home") {
        sessionStorage.setItem("DONETF_ACTIVE_MODULE", moduleName);
    }
    const htmlFunc = "f" + moduleName + "Html";

    // Auto-load module CSS if registered or present? Module JS can call fEnsureCss too.
    if (typeof window[htmlFunc] === "function") {
        window[htmlFunc]();
        return;
    }

    if ($LoadedJS.split(/\s+/).includes(moduleName)) {
        fFootRemarks("Module loaded, but " + htmlFunc + "() was not found.");
        return;
    }

    fFootRemarks("Loading " + moduleName + " module...");
    const script = document.createElement("script");
    script.src = `./modules/${moduleName}/${moduleName}.js?v=${Date.now()}`;
    script.async = true;
    script.onload = function () {
        $LoadedJS = $LoadedJS ? `${$LoadedJS} ${moduleName}` : moduleName;
        fFootRemarks(moduleName + " ready.");
        if (typeof window[htmlFunc] === "function") {
            window[htmlFunc]();
        }
    };
    script.onerror = function () {
        fFootRemarks("Error loading module: " + moduleName);
        alert("Could not load module script: modules/" + moduleName + "/" + moduleName + ".js");
    };
    document.head.appendChild(script);
}

var fLoadFolderHtml = fSwitchFolder;

/* ==========================================================================
   Authentication Flow
   ========================================================================== */

function fLogIn() {
    $TheDir = "Auth";
    $TheFile = "LoginModal.php";
    $WhereToPlace = "idNewModalHtml";
    $DoNext = "fOpenTheModal";
    $TheData = "None";
    fFetchPageNow();
    fFootRemarks("Enter mo jay username and password.");
}

function fOKLogInNow() {
    const username = $v("idxAgusar", true);
    const password = $v("idxAbra", true);
    if (!username || !password) {
        alert("Username and password are required.");
        return;
    }
    $TheDir = "Auth";
    $TheFile = "Authenticate.php";
    $WhereToPlace = "idPageWideVar";
    $DoNext = "fAfterLogin";
    $TheData = username + "|" + password;
    fFetchPageNow();
    fCloseTheModal();
}

function fAfterLogin() {
    const status = $i("idLoginStatus");
    if (status !== "OK") {
        alert($i("idUserLogRem") || "Invalid username or password.");
        fFootRemarks("Login failed.");
        return;
    }

    gIsLoggedIn = true;
    document.getElementById("idhBranch").innerHTML = $i("idUserBranch");
    document.getElementById("idhDepartment").innerHTML = $i("idUserDepartment");

    const barLogin = document.getElementById("idMyBarLogin");
    if (barLogin) {
        barLogin.setAttribute("hidden", "true");
        barLogin.classList.add("is-hidden");
    }

    const barMenu = document.getElementById("idMyBarMenu");
    if (barMenu) {
        barMenu.removeAttribute("hidden");
        barMenu.style.display = "block";
    }

    fPlsGoHome();
    fFootRemarks("Welcome, " + $i("idUserNagan"));
}

function fLogOut() {
    $TheDir = "Auth";
    $TheFile = "Logout.php";
    $WhereToPlace = "idPageWideVar";
    $DoNext = "fAfterLogout";
    $TheData = "";
    fFetchPageNow();
}

function fAfterLogout() {
    gIsLoggedIn = false;
    sessionStorage.removeItem("DONETF_ACTIVE_MODULE");
    document.getElementById("idhBranch").innerHTML = "";
    document.getElementById("idhDepartment").innerHTML = "";

    const barMenu = document.getElementById("idMyBarMenu");
    if (barMenu) {
        barMenu.setAttribute("hidden", "true");
        barMenu.style.display = "none";
        barMenu.innerHTML = "";
    }

    const barLogin = document.getElementById("idMyBarLogin");
    if (barLogin) {
        barLogin.removeAttribute("hidden");
        barLogin.classList.remove("is-hidden");
    }

    fLoadHomePage();
    fFootRemarks("Logged out.");
}

/* ==========================================================================
   Theme & Layout Helpers
   ========================================================================== */

function fLighten(hex, p) {
    hex = hex.replace("#", "");
    let r = parseInt(hex.substr(0, 2), 16), g = parseInt(hex.substr(2, 2), 16), b = parseInt(hex.substr(4, 2), 16);
    r = Math.min(255, Math.round(r + (255 - r) * p / 100));
    g = Math.min(255, Math.round(g + (255 - g) * p / 100));
    b = Math.min(255, Math.round(b + (255 - b) * p / 100));
    return "#" + r.toString(16).padStart(2, "0") + g.toString(16).padStart(2, "0") + b.toString(16).padStart(2, "0");
}

function fDarken(hex, p) {
    hex = hex.replace("#", "");
    let r = parseInt(hex.substr(0, 2), 16), g = parseInt(hex.substr(2, 2), 16), b = parseInt(hex.substr(4, 2), 16);
    r = Math.max(0, Math.round(r * (1 - p / 100)));
    g = Math.max(0, Math.round(g * (1 - p / 100)));
    b = Math.max(0, Math.round(b * (1 - p / 100)));
    return "#" + r.toString(16).padStart(2, "0") + g.toString(16).padStart(2, "0") + b.toString(16).padStart(2, "0");
}

function fApplyThemeColors(color) {
    document.documentElement.style.setProperty("--theme1", color);
    document.documentElement.style.setProperty("--theme2", fLighten(color, 25));
    document.documentElement.style.setProperty("--theme-light", fLighten(color, 35));
    document.documentElement.style.setProperty("--theme-dark", fDarken(color, 30));
}

function fChangeTheme(color) {
    fApplyThemeColors(color);
    localStorage.setItem("DONETF_THEME", color);
}

function fSyncHeaderSpacer() {
    const hdr = document.getElementById("idStickyHeaderContainer");
    const spacer = document.getElementById("idHeaderSpacer");
    if (hdr && spacer) {
        spacer.style.height = hdr.offsetHeight + "px";
    }
}

/**
 * Reusable client-side table search filter.
 */
function fFilterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;
    const term = input.value.toUpperCase();
    const rows = table.querySelectorAll("tbody tr");
    rows.forEach((row) => {
        row.style.display = row.innerText.toUpperCase().includes(term) ? "" : "none";
    });
}

function fStartDevWatch() {
    if (!window.DON_DEV_MODE) return;
    let lastStamp = null;
    setInterval(async () => {
        if (document.hidden) return;
        try {
            const res = await fetch(`./core/dev_watch.php?t=${Date.now()}`, { cache: "no-store" });
            if (!res.ok) return;
            const stamp = (await res.text()).trim();
            if (lastStamp === null) {
                lastStamp = stamp;
            } else if (stamp && stamp !== lastStamp) {
                window.location.reload();
            }
        } catch (e) {
            // Ignore transient server restarts
        }
    }, 1000);
}

window.addEventListener("resize", fSyncHeaderSpacer);
window.addEventListener("DOMContentLoaded", () => {
    const saved = localStorage.getItem("DONETF_THEME") || "#2563eb";
    fApplyThemeColors(saved);
    const picker = document.getElementById("idThemePicker");
    if (picker) picker.value = saved;

    const hdrEl = document.getElementById("idStickyHeaderContainer");
    if (hdrEl && window.ResizeObserver) {
        new ResizeObserver(fSyncHeaderSpacer).observe(hdrEl);
    }
    fSyncHeaderSpacer();
    fStartDevWatch();
});

