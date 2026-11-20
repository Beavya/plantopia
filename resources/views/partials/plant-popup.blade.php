<div class="plant-popup" id="plant-popup">
    <div class="plant-popup-header">
        @auth
            <button type="button">В коллекцию</button>
        @endauth
        <button type="button" id="plant-popup-close">
            <img src="{{ asset('assets/img/icon/cross.svg') }}" alt="close">
        </button>
    </div>

    <div class="plant-popup-content-no-note">
        <div class="plant-popup-top">
            <img class="plant-popup-image" id="popup-image" src="" alt="">
            <div class="plant-popup-description">
                <h1 id="popup-name"></h1>
                <h2 id="popup-categories"></h2>
                <p id="popup-description"></p>
            </div>
        </div>

        <div class="plant-popup-bottom">
            <div class="plant-popup-care-no-note">
                <div class="plant-popup-care-item">
                    <img src="{{ asset('assets/img/icon/sun.svg') }}" alt="sun">
                    <p id="popup-light"></p>
                </div>
                <div class="plant-popup-care-item">
                    <img src="{{ asset('assets/img/icon/water.svg') }}" alt="water">
                    <p id="popup-water"></p>
                </div>
                <div class="plant-popup-care-item">
                    <img src="{{ asset('assets/img/icon/pshikalka.svg') }}" alt="pshikalka">
                    <p id="popup-humidity"></p>
                </div>
                <div class="plant-popup-care-item">
                    <img src="{{ asset('assets/img/icon/flower.svg') }}" alt="flower">
                    <p id="popup-fertilizer"></p>
                </div>
                <div class="plant-popup-care-item">
                    <img src="{{ asset('assets/img/icon/pet.svg') }}" alt="pet">
                    <p id="popup-pet"></p>
                </div>
                <div class="plant-popup-care-item">
                    <img src="{{ asset('assets/img/icon/bear.svg') }}" alt="bear">
                    <p id="popup-child"></p>
                </div>
            </div>
        </div>
    </div>
</div>
