<div class="form-row">
                <label>Тип фильтра</label>
                <select name="filter_type" id="filter_type" class="form-select">
                    <option value="">Выберите тип фильтра</option>
                    <option value="flower">Вид цветов</option>
                    <option value="price">Стоимость</option>
                </select>
            </div>

            <div class="form-row">
                <label>Наименование</label>
                <input type="text" name="name" placeholder="Название фильтра" required>
            </div>            
        
            <div class="form-row">
                <label>Позиция</label>
                <input type="number" name="position" placeholder="Порядковый номер">
            </div>
        
            <div class="form-row">
                <label>Видимость</label>
                <input type="checkbox" name="visibility" value="1">
            </div>
        
            <div class="form-row flexcent">
                <button type="submit" class="btn">Добавить</button>
            </div>