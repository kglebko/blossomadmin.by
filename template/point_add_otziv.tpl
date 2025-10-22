<div class="form-row">
                <label>Имя покупателя</label>
                <input type="text" name="name" placeholder="Имя покупателя" required>
            </div>

            <div class="form-row">
                <label>Текст отзыва</label>
                <input type="text" name="review_text" placeholder="Отзыв покупателя">
            </div>            
        
            <div class="form-row">
                <label>Оценка</label>
                <select name="review_grade" id="review_grade" class="form-select">
                    <option value="">Выберите оценку</option>
                    <option value="5">5</option>
                    <option value="4">4</option>
                    <option value="3">3</option>
                    <option value="2">2</option>
                    <option value="1">1</option>
                </select>
            </div>

            <div class="form-row">
                <label for="review_date">Дата отзыва</label>
                <input type="date" id="review_date" name="review_date" required class="date-input">
            </div>            

            <div class="form-row">
                <label>Видимость</label>
                <input type="checkbox" name="visibility" value="1">
            </div>
        
            <div class="form-row flexcent">
                <button type="submit" class="btn">Добавить</button>
            </div>