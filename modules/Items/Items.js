// Items Module JS
var gItemsFilter = "YES";

function fItemsHtml() {
    $TheDir = "Items";
    $TheFile = "ItemsHtml.php";
    $WhereToPlace = "idHtmlContent";
    $DoNext = "fItemsMenu";
    $TheData = "Init";
    fFetchPageNow();
}

function fItemsMenu() {
    $TheDir = "Items";
    $TheFile = "ItemsMenu.php";
    $WhereToPlace = "idMyBarMenu";
    $DoNext = "fShowItems";
    $TheData = "";
    fFetchPageNow();
}

function fShowItems(status) {
    if (status !== undefined) {
        gItemsFilter = status;
    }
    $TheDir = "Items";
    $TheFile = "ShowItems.php";
    $WhereToPlace = "idFirstCol";
    $DoNext = "NA";
    $TheData = gItemsFilter;
    fFetchPageNow();
}

function fAddItem() {
    $TheDir = "Items";
    $TheFile = "ItemInfo.php";
    $WhereToPlace = "idSecondCol";
    $DoNext = "NA";
    $TheData = "Create|0";
    fFetchPageNow();
    fFootRemarks("Creating new item...");
}

function fEditItem(id) {
    $TheDir = "Items";
    $TheFile = "ItemInfo.php";
    $WhereToPlace = "idSecondCol";
    $DoNext = "NA";
    $TheData = "Edit|" + id;
    fFetchPageNow();
    fFootRemarks("Editing item #" + id);
}

function fCUDItems() {
    const mode     = $i("idDoWhat");
    const id       = $i("idmAutoNo");
    const code     = $v("idcCode");
    const name     = $v("idcName");
    const category = $v("idcCategory");
    const price    = $v("idcPrice", true) || "0";
    const stock    = $v("idcStock", true) || "0";
    const active   = $v("idcActive");

    if (!code || !name) {
        alert("Item Code and Name are required.");
        return;
    }

    $TheDir = "Items";
    $TheFile = "CUDItems.php";
    $WhereToPlace = "idFootRemarks";
    $DoNext = "fShowItems";
    $TheData = `${mode}|${id}|${code}|${name}|${category}|${price}|${stock}|${active}`;
    fFetchPageNow();
}

function fDeleteItem(id, name) {
    if (!confirm(`Delete item "${name}"?`)) return;
    $TheDir = "Items";
    $TheFile = "CUDItems.php";
    $WhereToPlace = "idFootRemarks";
    $DoNext = "fShowItems";
    $TheData = `Delete|${id}`;
    fFetchPageNow();
    document.getElementById("idSecondCol").innerHTML = '<p class="w3-text-grey">Select an item or click <b>New Item</b>.</p>';
}

