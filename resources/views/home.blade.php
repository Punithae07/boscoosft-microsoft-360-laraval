@include('partials.header')

<main>
      <!-- Hero Section -->
      <section class="soft-gradient-section relative overflow-hidden pt-32">
        <div class="hero-grid absolute inset-0"></div>
        <div
          class="absolute left-1/2 top-28 h-72 w-72 -translate-x-1/2 rounded-full bg-violet-300/30 blur-3xl"
        ></div>
        <div
          class="absolute right-10 top-32 h-72 w-72 rounded-full bg-sky-300/35 blur-3xl animate-float-slow"
        ></div>
        <div
          class="absolute bottom-20 left-8 h-64 w-64 rounded-full bg-fuchsia-200/40 blur-3xl animate-float"
        ></div>

        <div
          class="relative z-10 mx-auto flex min-h-[calc(100vh-80px)] max-w-7xl flex-col items-center justify-center gap-8 px-6 pb-8 lg:px-8"
        >
          <div class="animate-fade-up max-w-5xl text-center">
            <div class="eyebrow-pill mb-6">
              <span class="material-symbols-outlined text-sm text-violet-700"
                >verified</span
              >
              <span class="text-label-md font-semibold text-slate-700"
                >Intelligent CRM Solutions</span
              >
            </div>
            <h1
              class="mx-auto mb-6 max-w-5xl font-display-xl text-4xl font-black leading-tight text-slate-950 sm:text-5xl lg:text-6xl"
            >
              Microsoft Dynamics 365 CRM Solutions Built for
              <span
                class="bg-gradient-to-r from-violet-700 via-indigo-600 to-sky-500 bg-clip-text text-transparent"
                >Smarter Business Growth</span
              >
            </h1>
            <p
              class="mx-auto mb-4 max-w-6xl font-body-lg text-lg leading-relaxed text-slate-600"
            >
              Boscosoft Technologies helps organizations implement, customize,
              automate, and optimize Microsoft Dynamics 365 CRM to improve sales
              visibility, customer engagement, service efficiency, and business
              decision-making.
            </p>
            <p
              class="mx-auto mb-4 max-w-6xl font-body-lg text-lg leading-relaxed text-slate-600 hidden md:block"
            >
              As an official Microsoft Dynamics 365 CRM Implementation Partner,
              we help businesses move beyond scattered systems and manual
              processes into a connected Microsoft business platform powered by
              Dynamics 365, Dataverse, Power Platform, Power Automate, Power BI,
              and Copilot Studio.
            </p>
            <div class="flex flex-col justify-center gap-4 sm:flex-row">
              <a
                href="{{ route('page','contact') }}"
                class="rounded-full bg-gradient-to-b from-[#6f4dcc] to-[#56329f] px-9 py-4 font-headline-md text-body-md font-bold text-white shadow-xl shadow-violet-900/20 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl"
              >
                Book a Consultation
              </a>
              <a
                href="{{ route('page','services') }}"
                class="rounded-full border border-violet-200 bg-white/70 px-9 py-4 font-headline-md text-body-md font-bold text-slate-800 shadow-lg shadow-violet-100/40 backdrop-blur-xl transition-all duration-300 hover:-translate-y-1 hover:bg-white"
              >
                Explore Dynamics 365 Services
              </a>
            </div>
          </div>

          <div
            class="relative mx-auto h-[530px] rounded-[32px] w-full max-w-6xl animate-fade-up"
            style="animation-delay: 0.15s"
          >
            <!-- Background gradient shadow -->
            <div
              class="absolute -inset-4 top-10 rounded-[40px] bg-gradient-to-br from-violet-500 via-fuchsia-400 to-sky-400 opacity-25 blur-3xl z-0 pointer-events-none"
            ></div>

            <!-- Glassmorphic Bezel -->
            <div
              class="absolute inset-0 z-10 rounded-[32px] border border-white/60 bg-white/40 shadow-2xl shadow-violet-200/50 backdrop-blur-2xl p-2 sm:p-4"
            >
              <!-- Dashboard Wrapper -->
              <div
                class="relative w-full h-full flex flex-col rounded-[24px] overflow-visible"
              >
                <!-- Main Dashboard Box -->
                <div
                  class="relative z-10 w-full h-full rounded-[24px] overflow-hidden bg-white border border-slate-200/80 shadow-xl flex flex-col font-body-md"
                >
                  <!-- Header -->
                  <div
                    class="h-12 border-b border-slate-100 bg-slate-50/80 flex items-center px-4 shrink-0"
                  >
                    <div class="flex gap-2">
                      <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                      <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                      <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                    </div>
                    <div
                      class="flex-1 text-center font-mono text-[10px] sm:text-xs text-slate-500 opacity-80"
                    >
                      dynamics365.Boscosoft .com / dashboard
                    </div>
                    <div class="w-10 hidden sm:block"></div>
                  </div>

                  <!-- Body -->
                  <div
                    class="flex flex-1 overflow-hidden bg-gradient-to-br from-white via-violet-50/40 to-sky-50/40"
                  >
                    <!-- Sidebar -->
                    <div
                      class="hidden sm:flex w-40 flex-col gap-1 p-3 border-r border-slate-100"
                    >
                      <div
                        class="px-3 py-2 rounded-xl bg-violet-100 text-violet-700 text-sm font-semibold border border-violet-200/60"
                      >
                        Pipeline
                      </div>
                      <div
                        class="px-3 py-2 text-slate-600 text-sm hover:text-violet-700 hover:bg-slate-50 rounded-xl transition-colors cursor-pointer"
                      >
                        Accounts
                      </div>
                      <div
                        class="px-3 py-2 text-slate-600 text-sm hover:text-violet-700 hover:bg-slate-50 rounded-xl transition-colors cursor-pointer"
                      >
                        Activities
                      </div>
                      <div
                        class="px-3 py-2 text-slate-600 text-sm hover:text-violet-700 hover:bg-slate-50 rounded-xl transition-colors cursor-pointer"
                      >
                        Reports
                      </div>
                    </div>

                    <!-- Main Content -->
                    <div
                      class="flex-1 flex flex-col gap-4 p-4 sm:p-6 overflow-hidden"
                    >
                      <!-- Top Cards -->
                      <div
                        class="grid grid-cols-2 md:grid-cols-3 gap-4 shrink-0"
                      >
                        <div
                          class="rounded-2xl border border-slate-200 bg-white/80 shadow-sm p-4 backdrop-blur-sm"
                        >
                          <p
                            class="text-[10px] sm:text-xs text-slate-500 font-bold mb-1 uppercase tracking-wider"
                          >
                            Pipeline
                          </p>
                          <p
                            class="text-xl sm:text-2xl font-bold text-slate-900 mb-1"
                          >
                            $3.2M
                          </p>
                          <p class="text-xs text-sky-600 font-medium">
                            +12% vs last month
                          </p>
                        </div>
                        <div
                          class="rounded-2xl border border-slate-200 bg-white/80 shadow-sm p-4 backdrop-blur-sm"
                        >
                          <p
                            class="text-[10px] sm:text-xs text-slate-500 font-bold mb-1 uppercase tracking-wider"
                          >
                            New Leads
                          </p>
                          <p
                            class="text-xl sm:text-2xl font-bold text-slate-900 mb-1"
                          >
                            1,284
                          </p>
                          <p class="text-xs text-emerald-600 font-medium">
                            +9% vs last month
                          </p>
                        </div>
                        <div
                          class="rounded-2xl border border-slate-200 bg-white/80 shadow-sm p-4 hidden md:block backdrop-blur-sm"
                        >
                          <p
                            class="text-[10px] sm:text-xs text-slate-500 font-bold mb-1 uppercase tracking-wider"
                          >
                            Win Rate
                          </p>
                          <p
                            class="text-xl sm:text-2xl font-bold text-slate-900 mb-1"
                          >
                            37%
                          </p>
                          <p class="text-xs text-violet-600 font-medium">
                            +4% vs last month
                          </p>
                        </div>
                      </div>

                      <!-- Chart Area -->
                      <div
                        class="flex-1 rounded-2xl border border-slate-200 bg-white/80 shadow-sm p-4 sm:p-5 flex flex-col relative overflow-hidden backdrop-blur-sm"
                      >
                        <p class="text-sm text-slate-800 font-bold mb-6">
                          Sales Performance
                        </p>

                        <div
                          class="flex-1 flex items-end justify-between px-2 pb-6 gap-2 sm:gap-4 relative z-10"
                        >
                          <div
                            class="flex-1 w-full bg-gradient-to-t from-sky-400 to-violet-500 rounded-t-md opacity-80 h-[20%]"
                          ></div>
                          <div
                            class="flex-1 w-full bg-gradient-to-t from-sky-400 to-violet-500 rounded-t-md opacity-80 h-[45%]"
                          ></div>
                          <div
                            class="flex-1 w-full bg-gradient-to-t from-sky-400 to-violet-500 rounded-t-md opacity-80 h-[30%]"
                          ></div>
                          <div
                            class="flex-1 w-full bg-gradient-to-t from-sky-400 to-violet-500 rounded-t-md opacity-80 h-[65%]"
                          ></div>
                          <div
                            class="flex-1 w-full bg-gradient-to-t from-sky-400 to-violet-500 rounded-t-md opacity-80 h-[50%]"
                          ></div>
                          <div
                            class="flex-1 w-full bg-gradient-to-t from-sky-400 to-violet-500 rounded-t-md opacity-80 h-[85%]"
                          ></div>
                        </div>
                        <div
                          class="absolute bottom-4 left-0 w-full flex justify-between px-6 sm:px-7 text-[10px] sm:text-[11px] text-slate-500 font-medium z-10"
                        >
                          <span>Mon</span><span>Tue</span><span>Wed</span
                          ><span>Thu</span><span>Fri</span><span>Sat</span>
                        </div>
                        <div
                          class="absolute inset-0 flex flex-col justify-end pb-12 opacity-30"
                        >
                          <div
                            class="w-full h-[1px] bg-slate-200 mb-8 sm:mb-10"
                          ></div>
                          <div
                            class="w-full h-[1px] bg-slate-200 mb-8 sm:mb-10"
                          ></div>
                          <div
                            class="w-full h-[1px] bg-slate-200 mb-8 sm:mb-10"
                          ></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Floating Cards -->
                <div
                  class="absolute z-20 -left-4 sm:-left-12 top-24 w-56 sm:w-64 rounded-2xl border border-white/60 bg-white/95 p-3.5 shadow-[0_20px_50px_rgba(109,40,217,0.12)] backdrop-blur-xl animate-float flex items-center gap-4"
                >
                  <div
                    class="flex h-10 w-10 sm:h-11 sm:w-11 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600"
                  >
                    <i class="fa-solid fa-bolt text-base sm:text-lg"></i>
                  </div>
                  <div>
                    <p
                      class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5"
                    >
                      Follow-ups
                    </p>
                    <p
                      class="text-xs sm:text-sm font-bold text-slate-900 leading-tight"
                    >
                      Automated &middot; 142 today
                    </p>
                  </div>
                </div>

                <div
                  class="absolute z-20 -right-4 sm:-right-12 top-1/2 w-56 sm:w-64 rounded-2xl border border-white/60 bg-white/95 p-3.5 shadow-[0_20px_50px_rgba(14,165,233,0.12)] backdrop-blur-xl animate-float-slow flex items-center gap-4"
                  style="animation-delay: 1.5s"
                >
                  <div
                    class="flex h-10 w-10 sm:h-11 sm:w-11 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sky-600"
                  >
                    <i class="fa-solid fa-bullseye text-base sm:text-lg"></i>
                  </div>
                  <div>
                    <p
                      class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5"
                    >
                      Customer Data
                    </p>
                    <p
                      class="text-xs sm:text-sm font-bold text-slate-900 leading-tight"
                    >
                      Unified &middot; 12k records
                    </p>
                  </div>
                </div>

                <div
                  class="absolute z-20 -right-2 sm:-right-4 -bottom-6 w-48 sm:w-56 rounded-2xl border border-white/60 bg-white/95 p-3.5 shadow-[0_20px_50px_rgba(16,185,129,0.12)] backdrop-blur-xl animate-float flex items-center gap-4"
                  style="animation-delay: 3s"
                >
                  <div
                    class="flex h-10 w-10 sm:h-11 sm:w-11 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600"
                  >
                    <i
                      class="fa-solid fa-arrow-trend-up text-base sm:text-lg"
                    ></i>
                  </div>
                  <div>
                    <p
                      class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5"
                    >
                      Live Sales
                    </p>
                    <p
                      class="text-xs sm:text-sm font-bold text-slate-900 leading-tight"
                    >
                      $48,210 today
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- (remaining main content omitted for brevity in this scaffold) -->

    </main>

@include('partials.footer')
