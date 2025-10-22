<form class="form" action="/update_byket.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="{PRODUCT_ID}">

            <div class="form-row">
                <label>Наименование</label>
                <input type="text" name="name" value="{PRODUCT_NAME}" placeholder="Название букета" required>
            </div>

            <div class="form-row">
                <label>Фото</label>
                <div class="file-upload">
                    <label class="custom-file-upload">
                        <input type="file" name="photo" accept="image/*">
                        Выберите новый файл
                    </label>
                    <span class="file-name">Текущее фото:{PRODUCT_IMAGE}</span>
                </div>
            </div>

            <div class="form-row">
                <label>Стоимость</label>
                <input type="number" name="product_price" value="{PRODUCT_PRICE}" placeholder="Стоимость" required>
            </div>

            <div class="form-row">
                <label>Состав букета</label>
                <input type="text" name="composition" value="{PRODUCT_COMPOSITION}" placeholder="Состав букета (через запятую)">
            </div>

            <div class="form-row">
                <label>Вид цветов</label>
                <div class="checkbox-group">
                    {FLOWER}
                </div>
            </div>

            <div class="form-row">
                <label for="price_range">Фильтр стоимости</label>
                <select name="price_filter" class="form-select">
                    {COST}
                </select>
            </div>

            <div class="form-row">
                <label for="product_status">Статус продукта</label>
                <select name="product_status" id="product_status" class="form-select">
                    {STATUS_OPTIONS}
                </select>
            </div>

            <div class="form-row">
                <label>Видимость</label>
                <input type="checkbox" name="visibility" value="1" {VISIBILITY_CHECKED}>
            </div>

            <div class="form-row flexcent">
                <button type="submit" class="btn">Сохранить изменения</button>
            </div>

        </form>