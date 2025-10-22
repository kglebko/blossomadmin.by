 <input type="hidden" name="id" value="45"> <!-- ID отзыва -->
            <div class="form-row">
                <label>Имя покупателя</label>
                <input type="text" name="name" placeholder="Имя покупателя" value="Анна Петрова" required>
            </div>

            <div class="form-row">
                <label>Текст отзыва</label>
                <input type="text" name="review_text" placeholder="Отзыв покупателя" value="Очень понравился букет! Спасибо большое!">
            </div>            
        
            <div class="form-row">
                <label>Оценка</label>
                <select name="review_grade" id="review_grade" class="form-select">
                    <option value="">Выберите оценку</option>
                    <option value="5" selected>5</option>
                    <option value="4">4</option>
                    <option value="3">3</option>
                    <option value="2">2</option>
                    <option value="1">1</option>
                </select>
            </div>

            <div class="form-row">
                <label for="review_date">Дата отзыва</label>
                <input type="date" id="review_date" name="review_date" value="2024-12-25" required class="date-input">
            </div>            

            <div class="form-row">
                <label>Видимость</label>
                <input type="checkbox" name="visibility" value="1" checked>
            </div>
        
            <div class="form-row flexcent">
                <button type="submit" class="btn">Сохранить изменения</button>
            </div>