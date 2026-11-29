<div class="form-group captcha">
    <label for="captcha">Type the 5 numbers you see</label>
    <div class="captcha-image">{!! \App\Rules\Captcha::image() !!}</div>
    <input type="text" id="captcha" name="captcha" inputmode="numeric" autocomplete="off" maxlength="5" required>
    <a href="{{ url()->current() }}" class="captcha-new">Show a new code</a>
</div>
