// Users Admin Module JS
var gUsersFilter = "YES";

function fUsersHtml() {
    $TheDir = "Users";
    $TheFile = "UsersHtml.php";
    $WhereToPlace = "idHtmlContent";
    $DoNext = "fUsersMenu";
    $TheData = "Init";
    fFetchPageNow();
}

function fUsersMenu() {
    $TheDir = "Users";
    $TheFile = "UsersMenu.php";
    $WhereToPlace = "idMyBarMenu";
    $DoNext = "fShowUsers";
    $TheData = "";
    fFetchPageNow();
}

function fShowUsers(status) {
    if (status !== undefined) {
        gUsersFilter = status;
    }
    $TheDir = "Users";
    $TheFile = "ShowUsers.php";
    $WhereToPlace = "idFirstCol";
    $DoNext = "NA";
    $TheData = gUsersFilter;
    fFetchPageNow();
}

function fAddUser() {
    $TheDir = "Users";
    $TheFile = "UserInfo.php";
    $WhereToPlace = "idSecondCol";
    $DoNext = "NA";
    $TheData = "Create|0";
    fFetchPageNow();
    fFootRemarks("Creating new user...");
}

function fEditUser(id) {
    $TheDir = "Users";
    $TheFile = "UserInfo.php";
    $WhereToPlace = "idSecondCol";
    $DoNext = "NA";
    $TheData = "Edit|" + id;
    fFetchPageNow();
    fFootRemarks("Editing user #" + id);
}

function fCUDUsers() {
    const mode     = $i("idDoWhat");
    const id       = $i("idmAutoNo");
    const username = $v("idcUsername", true);
    const fullName = $v("idcFullName");
    const branch   = $v("idcBranch");
    const dept     = $v("idcDepartment");
    const level    = $v("idcUserLevel", true);
    const active   = $v("idcActive");
    const password = $v("idcPassword", true);

    if (!username || !fullName) {
        alert("Username and Full Name are required.");
        return;
    }
    if (mode === "Create" && !password) {
        alert("Password is required for a new user.");
        return;
    }

    const checked = Array.from(document.querySelectorAll(".don-mod-chk:checked"))
        .map((cb) => cb.value)
        .join(",");

    $TheDir = "Users";
    $TheFile = "CUDUsers.php";
    $WhereToPlace = "idFootRemarks";
    $DoNext = "fShowUsers";
    $TheData = `${mode}|${id}|${username}|${fullName}|${branch}|${dept}|${level}|${active}|${password}|${checked}`;
    fFetchPageNow();
}

