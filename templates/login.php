<?php
defined( 'ABSPATH' ) || exit;
get_header();
$s     = NCA\Core\Settings::public_view();
$phone = $s['support_phone'] ?: ( $s['club_phone'] ?? '' );
$email = $s['club_email'] ?? '';
$site  = $s['club_website'] ?? '';
?>
<main x-data="loginPage" class="mx-auto flex min-h-dvh w-full max-w-6xl flex-col items-center justify-center gap-2 px-4 pb-8 pt-[calc(env(safe-area-inset-top)+1.5rem)]">
	<div class="grid w-full max-w-4xl items-stretch gap-5 lg:grid-cols-[1.05fr_1fr]">

		<section class="nca-glass-deep relative hidden overflow-hidden rounded-[30px] p-8 text-white lg:flex lg:flex-col lg:justify-between">
			<div class="pointer-events-none absolute -right-16 -top-20 size-64 rounded-full bg-gold-300/25 blur-3xl" aria-hidden="true"></div>
			<div class="pointer-events-none absolute -bottom-24 -left-10 size-72 rounded-full bg-brand-300/25 blur-3xl" aria-hidden="true"></div>

			<div class="relative">
				<div class="flex items-center gap-3">
					<?php nca_logo( 'size-12' ); ?>
					<span class="text-sm font-semibold uppercase tracking-[0.22em] text-gold-200"><?php echo esc_html( $s['club_name'] ); ?></span>
				</div>
				<h1 class="mt-10 text-[42px] font-bold leading-[1.05] tracking-tight">
					The club,<br><span class="text-gold-200">in one place.</span>
				</h1>
				<div class="mt-5 h-0.5 w-14 rounded-full bg-gradient-to-r from-gold-300 to-transparent"></div>
				<p class="mt-5 max-w-sm text-[15px] leading-relaxed text-white/75">Tee times, your guests, the gate desk and the office. One account, one calm place to work.</p>
			</div>

			<ul class="relative mt-10 grid gap-3 text-sm text-white/80">
				<li class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-xl bg-white/10 ring-1 ring-white/15"><?php nca_icon( 'flag', 'size-4' ); ?></span>Book and move your tee time</li>
				<li class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-xl bg-white/10 ring-1 ring-white/15"><?php nca_icon( 'user-plus', 'size-4' ); ?></span>Register your guests before you arrive</li>
				<li class="flex items-center gap-3"><span class="grid size-9 place-items-center rounded-xl bg-white/10 ring-1 ring-white/15"><?php nca_icon( 'shield-check', 'size-4' ); ?></span>Private to the club and its members</li>
			</ul>
		</section>

		<section class="<?php nca_class( 'card_pad' ); ?> relative overflow-hidden !p-6 sm:!p-8">
			<div class="pointer-events-none absolute -right-12 -top-16 size-44 rounded-full bg-brand-200/40 blur-3xl" aria-hidden="true"></div>

			<div class="relative flex flex-col items-center text-center lg:hidden">
				<?php nca_logo( 'size-20 drop-shadow-[0_14px_26px_rgba(15,97,69,0.35)]' ); ?>
				<h1 class="mt-3 text-2xl font-bold tracking-tight"><?php echo esc_html( $s['club_name'] ); ?></h1>
				<p class="text-sm text-slate-600">Sign in to the Nyeri Club app</p>
			</div>

			<div class="relative mt-5 hidden lg:block">
				<p class="text-[13px] font-semibold uppercase tracking-[0.18em] text-brand-600">Welcome back</p>
				<h2 class="mt-1 text-[28px] font-bold tracking-tight">Sign in</h2>
				<div class="nca-rule mt-3"></div>
				<p class="mt-3 text-sm text-slate-500">Use the club account the office gave you.</p>
			</div>

			<div class="relative mt-5">
				<div x-show="showTabs" class="nca-seg grid-cols-2" role="tablist">
					<button type="button" role="tab" :aria-selected="tab === 'password'" @click="setTab('password')">Password</button>
					<button type="button" role="tab" :aria-selected="tab === 'link'" @click="setTab('link')">Link or code</button>
				</div>

				<div class="mt-4 grid gap-4">
					<div>
						<label class="<?php nca_class( 'label' ); ?>" for="lg-id">Email, member number or username<?php nca_req(); ?></label>
						<input id="lg-id" type="text" inputmode="email" autocomplete="username" autocapitalize="none" spellcheck="false" class="<?php nca_class( 'input' ); ?>" x-model="identifier" placeholder="you@example.com" @keydown.enter="submit">
					</div>

					<div x-show="tab === 'password'" class="grid gap-4">
						<div>
							<label class="<?php nca_class( 'label' ); ?>" for="lg-pw">Password<?php nca_req(); ?></label>
							<div class="relative">
								<input id="lg-pw" :type="show ? 'text' : 'password'" autocomplete="current-password" class="<?php nca_class( 'input' ); ?> pr-14" x-model="password" @keydown.enter="submit">
								<button type="button" class="absolute right-1.5 top-1.5 grid size-9 place-items-center rounded-xl text-slate-500 hover:bg-white/70" @click="show = !show" :aria-label="show ? 'Hide password' : 'Show password'">
									<span x-show="!show"><?php nca_icon( 'eye' ); ?></span><span x-show="show" x-cloak class="<?php nca_class( 'cloak' ); ?>"><?php nca_icon( 'eye-off' ); ?></span>
								</button>
							</div>
						</div>
						<label class="flex items-center gap-3 text-sm font-medium text-slate-600"><input type="checkbox" class="size-5 accent-brand-500" x-model="remember">Keep me signed in</label>
						<button type="button" class="<?php nca_class( 'primary' ); ?> w-full" @click="submit" :disabled="busy"><span x-text="busy ? 'Signing in' : 'Sign in'"></span><?php nca_icon( 'arrow-right', 'size-4' ); ?></button>
					</div>

					<div x-show="tab === 'link'" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-3">
						<div x-show="!sent" class="grid gap-2.5">
							<button type="button" class="<?php nca_class( 'primary' ); ?> w-full" @click="send()" :disabled="busy"><?php nca_icon( 'mail' ); ?>Send me a code</button>
							<p class="text-center text-xs text-slate-500" x-show="smsOn">We send the same code by email and, if we have your phone number, by SMS.</p>
							<p class="text-center text-xs text-slate-500" x-show="!smsOn">We send the code by email.</p>
						</div>
						<div x-show="sent" x-cloak class="<?php nca_class( 'cloak' ); ?> grid gap-3">
							<p class="rounded-2xl bg-fairway-50 p-3.5 text-sm font-medium text-fairway-700" x-text="notice"></p>
							<div>
								<label class="<?php nca_class( 'label' ); ?>" for="lg-code">Six digit code<?php nca_req(); ?></label>
								<input id="lg-code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" class="<?php nca_class( 'input' ); ?> text-center text-2xl font-bold tracking-[0.5em]" x-model="code" @keydown.enter="verifyCode" placeholder="000000">
							</div>
							<button type="button" class="<?php nca_class( 'primary' ); ?> w-full" @click="verifyCode" :disabled="busy || code.length < 6">Sign in</button>
							<button type="button" class="text-sm font-semibold text-brand-600" @click="again">Send another</button>
						</div>
					</div>

					<div x-ref="cf" x-show="turnstileOn" x-cloak class="<?php nca_class( 'cloak' ); ?> min-h-[65px]"></div>

					<p class="rounded-2xl bg-rose-50 p-3.5 text-sm font-medium text-rose-700" x-show="error" x-text="error" role="alert"></p>
				</div>
			</div>

			<?php if ( $phone ) : ?>
				<div class="relative mt-5 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 rounded-2xl border border-brand-200 bg-brand-50 px-4 py-2.5 text-center dark:border-brand-700 dark:bg-brand-900/40">
					<p class="text-sm font-semibold text-brand-900 dark:text-white">Trouble signing in?</p>
					<p class="text-[13px] text-brand-800 dark:text-brand-100">Call the office.</p>
					<a class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-700 dark:bg-brand-500 dark:hover:bg-brand-400" href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php nca_icon( 'phone', 'size-3.5' ); ?>Call office</a>
				</div>
			<?php else : ?>
				<p class="relative mt-5 text-center text-sm text-slate-600 dark:text-slate-600">New here? The club office creates your account.</p>
			<?php endif; ?>
		</section>
	</div>
	<?php get_template_part( 'template-parts/site-footer' ); ?>
</main>
<?php get_footer(); ?>
