<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <meta name="referrer" content="origin">

    <title>Avtomaktab | Elektron ta'lim</title>

    <link rel="stylesheet" href="main.css">
</head>

<body>

    <!-- HEADER -->

    <header>
        <h1>🚘KUAF AVTOMAKTAB</h1>

        <nav>
            <a href="#home">Bosh sahifa</a>
            <a href="#features">Bo‘limlar</a>
            <a href="#lessons">Darsliklar</a>
            <a href="#about">Biz haqimizda</a>
        </nav>
    </header>


    <!-- HERO -->

    <section class="hero" id="home">

        <h2>AVTOMAKTAB ELEKTRON TA'LIM PLATFORMASI</h2>

        <p>Yo‘l harakati qoidalarini biz bilan o‘rganing!</p>

        <label>Bilimli haydovchi — xavfsiz harakat.</label>

    </section>


    <!-- ASOSIY CONTAINER -->

    <main class="container">

        <h2>📚 AVTOMAKTAB DARSLIKLARI</h2>

        <p class="intro">
            Avtomaktab elektron ta'lim platformasiga xush kelibsiz!
            Ushbu platforma orqali O‘zbekiston Respublikasida amal
            qiluvchi yo‘l harakati qoidalarini o‘rganishingiz,
            haydovchilik bilimlaringizni oshirishingiz mumkin.
        </p>


        <!-- 3 TA INTERAKTIV OYNA -->

        <section class="feature-section" id="features">

            <h2>AVTOMAKTAB BO‘LIMLARI</h2>

            <p class="feature-intro">
                O‘zingizga kerakli bo‘limni tanlang.
            </p>

            <div class="feature-container">

                <!-- PRAVA -->

                <div class="feature-card">
           <img
                        src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d"
                        alt="Haydovchilik hujjatlari">

                    <div class="feature-info">

                        <h3>01. PRAVA</h3>

                        <p>Haydovchilik guvohnomasi</p>

                        <div class="feature-details">

                            <p>Guvohnoma olish haqida ma'lumotlar:</p>

                            <ul>
                                <li>Haydovchilik toifalari</li>
                                <li>Kerakli hujjatlar</li>
                                <li>O‘qish tartibi</li>
                                <li>Guvohnoma olish jarayoni</li>
                            </ul>

                        </div>

                    </div>

                </div>


                <!-- DRIVE ZONE -->

                <div class="feature-card">

                    <img
                        src="c:\Users\User\Downloads\image.png  "
                        alt="Avtomobil boshqarish">

                    <div class="feature-info">

                        <h3>02. AVTO DRIVE ZONE</h3>

                        <p>Amaliy haydovchilik mashg‘ulotlari</p>

                        <div class="feature-details">

                            <p>Avtomobil boshqarish bo‘yicha:</p>

                            <ul>
                                <li>Avtomobilni boshqarish</li>
                                <li>Parkovka qilish</li>
                                <li>Harakatlanish qoidalari</li>
                                <li>Amaliy mashg‘ulotlar</li>
                            </ul>

                        </div>

                    </div>

                </div>


                <!-- IMTIHON -->

                <div class="feature-card">

                    <img
                        src="c:\Users\User\Downloads\Haydovchilik imtihonida nazariy sinov.png"
                        alt="Imtihon jarayoni">

                    <div class="feature-info">

                        <h3>03. IMTIHON</h3>

                        <p>Bilimingizni sinovdan o‘tkazing</p>

                        <div class="feature-details">

                            <p>Imtihonga tayyorgarlik:</p>

                            <ul>
                                <li>Yo‘l harakati qoidalari testi</li>
                                <li>Yo‘l belgilari bo‘yicha savollar</li>
                                <li>Nazariy bilimlar</li>
                                <li>Amaliy imtihon</li>
                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- DARSLIKLAR NARXLARI -->

        <section class="price-section">

            <h2>Avtomaktab darsliklari narxlari</h2>

            <p class="price-intro">
                O‘zingizga mos darsliklar bo‘limini tanlang.
            </p>

            <div class="price-buttons">

                <button onclick="showPrice('cheap')">
                    Boshlang‘ich toifadagi darsliklar
                </button>

                <button onclick="showPrice('medium')">
                    Maxsus Drive Zone
                </button>

                <button onclick="showPrice('expensive')">
                    Chuqurlashtirilgan darsliklar
                </button>

            </div>

            <div id="priceContent" class="price-content">

                <h3>Darsliklar narxlari</h3>

                <p>
                    Narxlar ro‘yxatini ko‘rish uchun
                    yuqoridagi bo‘limlardan birini tanlang.
                </p>

            </div>

        </section>


        <!-- DARSLIK KATEGORIYALARI -->

        <h2 id="lessons">YO‘L HARAKATI DARSLIKLARI</h2>

        <div class="categories">

            <button onclick="showLesson('qoidalar')">
                Yo‘l harakati qoidalari
            </button>

            <button onclick="showLesson('belgilar')">
                Yo‘l belgilari
            </button>

            <button onclick="showLesson('svetofor')">
                Svetofor qoidalari
            </button>

            <button onclick="showLesson('haydovchi')">
                Haydovchi majburiyatlari
            </button>

        </div>


        <!-- DARSLIK MA'LUMOTLARI -->

        <section id="lessonContent" class="lesson-content">

            <h2>🚦 Yo‘l harakati qoidalarini o‘rganish</h2>

            <p>
                Yuqoridagi bo‘limlardan birini tanlang.
                Tanlangan darslikning mavzulari va tushuntirishlari
                shu yerda ko‘rinadi.
            </p>

        </section>


        <!-- BIZ HAQIMIZDA -->

        <section class="about" id="about">

            <h2>Biz haqimizda</h2>

            <p>
                Ushbu elektron avtomaktab platformasi haydovchilikka
                qiziquvchilar uchun mo‘ljallangan. Sayt orqali yo‘l
                harakati qoidalari, yo‘l belgilari, svetofor ishoralari
                va haydovchilarning majburiyatlari bilan tanishish mumkin.

                Bizning maqsadimiz — bilimli, mas'uliyatli va xavfsiz
                harakatlanadigan haydovchilarni tayyorlashga yordam berish.
            </p>

        </section>

    </main>


    <!-- FOOTER -->

    <footer>
        <p>© 2026 AVTOMAKTAB | Barcha huquqlar himoyalangan</p>
    </footer>


    <!-- JAVASCRIPT -->

    <script>

        // DARSLIKLAR

        function showLesson(type) {

            const content = document.getElementById("lessonContent");

            const lessons = {

                qoidalar: `
                    <h2>🚘 Yo‘l harakati qoidalari</h2>

                    <h3>1. Umumiy qoidalar</h3>
                    <p>Yo‘l harakati ishtirokchilari belgilangan qoidalarga amal qilishi shart.</p>

                    <h3>2. Harakat xavfsizligi</h3>
                    <p>Haydovchi boshqa yo‘l harakati ishtirokchilariga xavf tug‘dirmasligi kerak.</p>

                    <h3>3. Tezlik qoidalari</h3>
                    <p>Haydovchi yo‘l belgilari va tezlik cheklovlariga rioya qilishi kerak.</p>

                    <h3>4. Piyodalar o‘tish joyi</h3>
                    <p>Haydovchi piyodalarga belgilangan tartibda yo‘l berishi shart.</p>
                `,

                belgilar: `
                    <h2>🚦 Yo‘l belgilari</h2>

                    <h3>1. Ogohlantiruvchi belgilar</h3>
                    <p>Oldindagi xavf haqida ogohlantiradi.</p>

                    <h3>2. Imtiyoz belgilari</h3>
                    <p>Harakatlanish navbatini belgilaydi.</p>

                    <h3>3. Taqiqlovchi belgilar</h3>
                    <p>Muayyan harakatlarni taqiqlaydi.</p>

                    <h3>4. Buyuruvchi belgilar</h3>
                    <p>Belgilangan yo‘nalishda harakatlanishni bildiradi.</p>

                    <h3>5. Axborot-ko‘rsatkich belgilari</h3>
                    <p>Yo‘l va manzillar haqida ma'lumot beradi.</p>
                `,

                svetofor: `
                    <h2>🚥 Svetofor qoidalari</h2>

                    <h3>Qizil chiroq</h3>
                    <p>Harakatlanish taqiqlanadi.</p>

                    <h3>Sariq chiroq</h3>
                    <p>Harakatlanishni taqiqlaydi, qonunchilikdagi istisnolar bundan mustasno.</p>

                    <h3>Yashil chiroq</h3>
                    <p>Harakatlanishga ruxsat beradi.</p>

                    <h3>Miltillovchi sariq chiroq</h3>
                    <p>Ehtiyotkorlik bilan harakatlanish zarurligini bildiradi.</p>
                `,

                haydovchi: `
                    <h2>👨‍✈️ Haydovchining majburiyatlari</h2>

                    <h3>1. Hujjatlar</h3>
                    <p>Haydovchi boshqarish uchun zarur hujjatlarga ega bo‘lishi kerak.</p>

                    <h3>2. Xavfsizlik kamari</h3>
                    <p>Haydovchi va yo‘lovchilar xavfsizlik kamaridan foydalanishlari kerak.</p>

                    <h3>3. Texnik holat</h3>
                    <p>Transport vositasi texnik jihatdan soz bo‘lishi kerak.</p>

                    <h3>4. Yo‘l-transport hodisasi</h3>
                    <p>Hodisa sodir bo‘lganda qonunchilikda belgilangan choralarni ko‘rish kerak.</p>
                `

            };

            content.innerHTML = lessons[type];

            content.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });

        }


        // NARXLAR

        function showPrice(type) {

            const content = document.getElementById("priceContent");

            const prices = {

                cheap: `
                    <h3>Boshlang‘ich toifadagi darsliklar</h3>

                    <div class="price-list">

                        <div class="price-card">
                            <h4>Yo‘l harakati qoidalari</h4>
                            <p>25 000 so‘m</p>
                        </div>

                        <div class="price-card">
                            <h4>Yo‘l belgilari</h4>
                            <p>20 000 so‘m</p>
                        </div>

                        <div class="price-card">
                            <h4>Svetofor qoidalari</h4>
                            <p>15 000 so‘m</p>
                        </div>

                    </div>
                `,

                medium: `
                    <h3>Maxsus Drive Zone</h3>

                    <div class="price-list">

                        <div class="price-card">
                            <h4>Haydovchilik asoslari</h4>
                            <p>55 000 so‘m</p>
                        </div>

                        <div class="price-card">
                            <h4>Amaliy mashg‘ulotlar</h4>
                            <p>65 000 so‘m</p>
                        </div>

                    </div>
                `,

                expensive: `
                    <h3>Chuqurlashtirilgan darsliklar</h3>

                    <div class="price-list">

                        <div class="price-card">
                            <h4>Professional haydovchilik</h4>
                            <p>85 000 so‘m</p>
                        </div>

                        <div class="price-card">
                            <h4>Avtomobil mexanikasi</h4>
                            <p>110 000 so‘m</p>
                        </div>

                        <div class="price-card">
                            <h4>To‘liq o‘quv qo‘llanma</h4>
                            <p>140 000 so‘m</p>
                        </div>

                    </div>
                `

            };

            content.innerHTML = prices[type];

            content.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });

        }

    </script>

</body>
</html>


