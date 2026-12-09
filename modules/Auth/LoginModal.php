<div class="w3-modal-content w3-card-4 w3-animate-zoom w3-round-large" style="max-width:400px; width:92%; margin:40px auto; overflow:hidden;">
    <div class="w3-container w3-padding-16 w3-display-container" style="background:var(--theme1); color:#fff;">
        <span class="w3-large"><b>Sign In to Donetf</b></span>
        <button type="button" onclick="fCloseTheModal()"
                class="w3-button w3-circle w3-white w3-display-topright w3-margin-right w3-margin-top w3-hover-red"
                title="Close">✕</button>
    </div>

    <div class="w3-container w3-padding-24">
        <label class="w3-small"><b>Username</b></label>
        <input class="w3-input w3-border w3-round w3-margin-bottom"
               type="text" id="idxAgusar" placeholder="Enter username"
               onkeydown="if(event.key==='Enter'){ event.preventDefault(); document.getElementById('idxAbra').focus(); }">

        <label class="w3-small"><b>Password</b></label>
        <input class="w3-input w3-border w3-round"
               type="password" id="idxAbra" placeholder="Enter password"
               onkeydown="if(event.key==='Enter'){ event.preventDefault(); document.getElementById('idBtnLogin').click(); }">
    </div>

    <div class="w3-container w3-padding-16 w3-light-grey">
        <button type="button" class="w3-button w3-round w3-white w3-border" onclick="fCloseTheModal()">Cancel</button>
        <button type="button" class="w3-button w3-round w3-right" style="background:var(--theme1); color:#fff;"
                id="idBtnLogin" onclick="fOKLogInNow()">Login</button>
    </div>

    <script>
        setTimeout(function () {
            const el = document.getElementById("idxAgusar");
            if (el) el.focus();
        }, 60);
    </script>
</div>

