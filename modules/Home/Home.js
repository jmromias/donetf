// Home Module JS
fEnsureCss("./modules/Home/Home.css");

function fHomeHtml() {
    $TheDir = "Home";
    $TheFile = "Home.html";
    $WhereToPlace = "idHtmlContent";
    $DoNext = "fShowHome";
    $TheData = "None";
    fFetchPageNow();
}

function fShowHome() {
    $TheDir = "Home";
    $TheFile = "ShowHome.php";
    $WhereToPlace = "idHomeContent";
    $DoNext = "NA";
    $TheData = "None";
    fFetchPageNow();
}

