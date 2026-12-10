<?php
defined( 'ABSPATH' ) || exit;
get_header();
$s     = NGB\Core\Settings::public_view();
$phone = $s['support_phone'];
?>
<main x-data="loginPage" class="mx-auto flex min-h-dvh w-full max-w-md flex-col justify-center px-4 py-8 pt-[calc(env(safe-area-inset-top)+2rem)]">
	<div class="mb-6 flex flex-col items-center text-center">
		<?php ngt_logo( 'size-24 shadow-[0_16px_40px_-12px_rgba(17,93,154,0.5)]' ); ?>
		<h1 class="mt-4 text-2xl font-bold tracking-tight"><?php echo esc_html( $s['club_name'] ); ?></h1>
		<p class="text-slate-600">Sign in to book your tee time</p>
	</div>

	<div class="<?php ngc( 'card_pad' ); ?>">
		<div x-show="showTabs" class="grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1" role="tablist">
			<button type="button" role="tab" :aria-selected="tab === 'password'" @click="setTab('password')" :class="tab === 'password' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-11 rounded-xl text-sm font-semibold transition">Password</button>
			<button type="button" role="tab" :aria-selected="tab === 'link'" @click="setTab('link')" :class="tab === 'link' ? 'bg-surface shadow-sm text-ink' : 'text-slate-500'" class="min-h-11 rounded-xl text-sm font-semibold transition">Link or code</button>
		</div>

		<div class="mt-4 grid gap-4">
			<div>
				<label class="<?php ngc( 'label' ); ?>" for="lg-id">Email, member number or username</label>
				<input id="lg-id" type="text" inputmode="email" autocomplete="username" autocapitalize="none" spellcheck="false" class="<?php ngc( 'input' ); ?>" x-model="identifier" placeholder="you@example.com" @keydown.enter="submit">
			</div>

			<div x-ref="cf" x-show="turnstileOn" x-cloak class="<?php ngc( 'cloak' ); ?> min-h-[65px]"></div>

			<div x-show="tab === 'password'" class="grid gap-4">
				<div>
					<label class="<?php ngc( 'label' ); ?>" for="lg-pw">Password</label>
					<div class="relative">
						<input id="lg-pw" :type="show ? 'text' : 'password'" autocomplete="current-password" class="<?php ngc( 'input' ); ?> pr-14" x-model="password" @keydown.enter="submit">
						<button type="button" class="absolute right-1.5 top-1.5 grid size-9 place-items-center rounded-xl text-slate-500 hover:bg-slate-100" @click="show = !show" :aria-label="show ? 'Hide password' : 'Show password'">
							<span x-show="!show"><?php ngi( 'eye' ); ?></span><span x-show="show" x-cloak class="<?php ngc( 'cloak' ); ?>"><?php ngi( 'eye-off' ); ?></span>
						</button>
					</div>
				</div>
				<label class="flex items-center gap-3 text-sm font-medium text-slate-600"><input type="checkbox" class="size-5 accent-brand-500" x-model="remember">Keep me signed in</label>
				<button type="button" class="<?php ngc( 'primary' ); ?> w-full" @click="submit" :disabled="busy"><span x-text="busy ? 'Signing in' : 'Sign in'"></span></button>
			</div>

			<div x-show="tab === 'link'" x-cloak class="<?php ngc( 'cloak' ); ?> grid gap-3">
				<div x-show="!sent" class="grid gap-2.5">
					<button type="button" class="<?php ngc( 'primary' ); ?> w-full" @click="send('email')" :disabled="busy"><?php ngi( 'mail' ); ?>Email me a link</button>
					<button type="button" class="<?php ngc( 'soft' ); ?> w-full" @click="send('sms')" :disabled="busy" x-show="smsOn"><?php ngi( 'smartphone' ); ?>Text me a code</button>
				</div>
				<div x-show="sent" x-cloak class="<?php ngc( 'cloak' ); ?> grid gap-3">
					<p class="rounded-2xl bg-fairway-50 p-3.5 text-sm font-medium text-fairway-700" x-text="notice"></p>
					<div>
						<label class="<?php ngc( 'label' ); ?>" for="lg-code">Six digit code</label>
						<input id="lg-code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" class="<?php ngc( 'input' ); ?> text-center text-2xl font-bold tracking-[0.5em]" x-model="code" @keydown.enter="verifyCode" placeholder="000000">
					</div>
					<button type="button" class="<?php ngc( 'primary' ); ?> w-full" @click="verifyCode" :disabled="busy || code.length < 6">Sign in</button>
					<button type="button" class="text-sm font-semibold text-brand-600" @click="again">Send another</button>
				</div>
			</div>

			<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="error" x-text="error" role="alert"></p>
		</div>
	</div>

	<?php if ( $phone ) : ?>
		<p class="mt-5 text-center text-sm text-slate-500">Trouble signing in? Call <a class="<?php ngc( 'link' ); ?>" href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
	<?php else : ?>
		<p class="mt-5 text-center text-sm text-slate-500">New here? The club office creates your account.</p>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/site-footer' ); ?>
</main>
<?php get_footer(); ?>
