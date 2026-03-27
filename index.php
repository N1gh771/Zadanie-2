<?php get_header(); ?>

<section id="hero">
    <div class="divhero">
        <h1>Kawiarnia Ciepło-Zimno</h1>
        <p><?php echo my_theme_get_hero_description(); ?></p>
        <a href="#offer" class="buttonhero">Zobacz nasze oferty!</a>
    </div>
</section>

<section id="about">
    <div class="divsection">
        <h2>O naszej kawiarni:</h2>
    </div>
    <div class="aboutus">
        <div class="aboutusText">
            <p><?php echo my_theme_get_aboutus_text() ?></p>
            <p><?php echo my_theme_get_aboutus_text2() ?></p>
        </div>
        <div class="aboutusImage">
            <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/11/e0/e5/bc/sala-donatello-caffe.jpg?w=900&h=500&s=1"
                alt="kawiarnia">
        </div>
    </div>
</section>

<section id="offer">
    <div class="divsection">
        <h2>Nasza Oferta:</h2>
    </div>
    <div class="ouroffer">
        <div class="kategoriaOferty">
            <h3>Kawa</h3>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Espresso</div>
                    <div class="opisOferty">Mocny, intensywny smak</div>
                </div>
                <div class="cenaOferty">12zł</div>
            </div>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Americano</div>
                    <div class="opisOferty">Espresso z gorącą wodą</div>
                </div>
                <div class="cenaOferty">14zł</div>
            </div>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Latte</div>
                    <div class="opisOferty">Espresso z dużą ilością mleka</div>
                </div>
                <div class="cenaOferty">16zł</div>
            </div>
        </div>
        <div class="kategoriaOferty">
            <h3>Śniadania</h3>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Jajecznica</div>
                    <div class="opisOferty">Na maśle, ze szczypiorkiem</div>
                </div>
                <div class="cenaOferty">19zł</div>
            </div>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Owsianka</div>
                    <div class="opisOferty">Z owocami i miodem</div>
                </div>
                <div class="cenaOferty">16zł</div>
            </div>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Kanapka</div>
                    <div class="opisOferty">Z szynką, serem i sałatą</div>
                </div>
                <div class="cenaOferty">10zł</div>
            </div>
        </div>
        <div class="kategoriaOferty">
            <h3>Desery</h3>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Brownie</div>
                    <div class="opisOferty">Ciasto czekoladowe z orzechami</div>
                </div>
                <div class="cenaOferty">15zł</div>
            </div>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Tiramisu</div>
                    <div class="opisOferty">Włoski deser z mascarpone</div>
                </div>
                <div class="cenaOferty">19zł</div>
            </div>
            <div class="oferta">
                <div>
                    <div class="nazwaOferty">Sernik</div>
                    <div class="opisOferty">Puszysta masa serowa na maślanym spodzie</div>
                </div>
                <div class="cenaOferty">16zł</div>
            </div>
        </div>
    </div>
</section>

<section id="contact">
    <div class="divsection">
        <h2>Kontakt do nas</h2>
    </div>
    <div class="ourcontact">
        <form action="#" id="contact" method="post">
            <div class="contactCategory">
                <label for="name">Twoje Imię i Nazwisko:</label>
                <input type="text" id="name" name="name" placeholder="Jan Kowalski" required>
            </div>
            <div class="contactCategory">
                <label for="email">Twój Adres Email:</label>
                <input type="email" id="email" name="email" placeholder="jankowalski@mail.com" required>
            </div>
            <div class="contactCategory">
                <label for="wiadomosc">Wiadomość do nas:</label>
                <textarea type="message" id="message" name="message" placeholder="Treść wiadomości..."
                    required></textarea>
            </div>
            <button type="submit" class="contactButton">Wyślij wiadomość</button>
        </form>
    </div>
    <div class="contactwithus">
        <h2>Skontaktujesz się z nami także:</h2>
        <ul>
            <li>Na ulicy: Karolewicza 25</li>
            <li>Przez numer: 000000000</li>
            <li>Oraz przez maila: CieploZimno@Mail.pl</li>
        </ul>
    </div>
</section>

<?php get_footer(); ?>