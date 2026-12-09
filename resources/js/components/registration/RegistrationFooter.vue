<script setup lang="ts">
const linkClass =
    'underline-offset-2 hover:underline focus-visible:underline focus-visible:outline-none';
</script>

<template>
    <footer
        class="relative px-4 pb-8 sm:px-8 lg:px-12 wide:absolute wide:right-[584px] wide:bottom-[34px] wide:left-[2.3%] wide:max-w-[893px] wide:px-0 wide:pb-0"
    >
        <div
            class="flex flex-col gap-4 rounded-[20px] bg-[#002530]/85 p-5 font-barlow text-[10px] leading-[1.2] text-white backdrop-blur-sm sm:flex-row sm:flex-wrap sm:p-6 wide:min-h-[180px] wide:flex-nowrap wide:items-start wide:gap-1 wide:rounded-none wide:bg-transparent wide:p-0 wide:backdrop-blur-none"
        >
            <div
                class="flex min-w-0 flex-col gap-3 sm:w-[358px] wide:w-auto wide:max-w-[358px] wide:flex-1"
            >
                <p>*As of April, 2026.</p>
                <p>
                    <strong class="font-bold">Limitations of Use:</strong>
                    The efficacy of SAPHNELO has not been evaluated in patients
                    with severe active lupus nephritis or severe active central
                    nervous system lupus. Use is not recommended in these
                    situations.<sup
                        class="align-super text-[6.45px] leading-none"
                        >1</sup
                    >
                </p>
                <p>
                    <strong class="font-bold">IFN-1</strong>, type 1 interferon;
                    <strong class="font-bold">SLE</strong>, systemic lupus
                    erythematosus; <strong class="font-bold">ST</strong>,
                    standard therapy.
                </p>
                <p>
                    <strong class="font-bold">References: 1</strong>. Saphnelo
                    (Anifrolumab) Summary of Product Characteristics (SmPC).
                    <strong class="font-bold">2</strong>. Mullard A. FDA
                    approves AstraZeneca’s anifrolumab for lupus. Nat Rev Drug
                    Discov. 2021;20(9):658.
                    <strong class="font-bold">3</strong>. Morand EF, van
                    Vollenhoven R, Furie RA, et al. LLDAS and remission
                    attainment with anifrolumab treatment in patients with
                    systemic lupus erythematosus: results from the TULIP and
                    long-term extension randomised controlled trials. Ann Rheum
                    Dis. 2025;84(5):777-788.
                </p>
            </div>

            <div class="sm:w-[297px] sm:shrink-0">
                <p class="font-bold">
                    For Reporting Adverse Events and/or Product Quality
                    Complaints:
                </p>
                <p>
                    Website:
                    <a
                        href="https://contactazmedical.astrazeneca.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        :class="linkClass"
                        >https://contactazmedical.astrazeneca.com</a
                    >
                </p>
                <p>
                    E-mail:
                    <a href="mailto:Ksa.ae@astrazeneca.com" :class="linkClass"
                        >Ksa.ae@astrazeneca.com</a
                    >
                </p>
                <p>
                    Call AstraZeneca (U.K.) LTD. CO. landline:
                    <a href="tel:+966112249235" :class="linkClass"
                        >+966 (11) 2249235</a
                    >
                </p>
                <p class="font-bold">For Medical Information Enquiries:</p>
                <p>
                    Website:
                    <a
                        href="https://contactazmedical.astrazeneca.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        :class="linkClass"
                        >https://contactazmedical.astrazeneca.com</a
                    >
                </p>
                <p>
                    E-mail:
                    <a
                        href="mailto:medinfo-ksa@astrazeneca.com"
                        :class="linkClass"
                        >medinfo-ksa@astrazeneca.com</a
                    >
                </p>
                <p>
                    Call AstraZeneca (U.K.) LTD. CO. landline :
                    <a href="tel:+966112249235" :class="linkClass"
                        >+966 (11) 2249235</a
                    >
                </p>
            </div>

            <address class="not-italic sm:w-[158px] sm:shrink-0">
                <strong class="block font-bold">AZ Saudi Address</strong>
                Al-Nakhlah Tower, 13th Floor, 7198 Prince Mohammed Ibn Salman
                Ibn Abdulaziz Road, Al Sahafa District, Unit No. 20, Riyadh
                13315 - 3642, Kingdom of Saudi Arabia
            </address>

            <div class="relative h-[80.65px] w-[68px] shrink-0">
                <img
                    src="/images/registration/qr-card.svg"
                    alt=""
                    width="68"
                    height="80.0475"
                    class="absolute top-0 left-0"
                />
                <p
                    class="absolute inset-x-0 top-[2.5px] z-10 text-center font-barlow-semi-condensed text-[6.121px] leading-[7.35px] font-bold whitespace-nowrap text-[#005865]"
                >
                    Scan here to view<br />Saudi SAPHNELO SmPC
                </p>
                <div
                    class="absolute top-[12.65px] left-0 size-[68px] overflow-hidden"
                >
                    <img
                        src="/images/registration/smpc-qr.png"
                        alt="QR code to view the Saudi SAPHNELO Summary of Product Characteristics"
                        width="68"
                        height="68"
                        class="size-[68.35px] max-w-none"
                    />
                </div>
            </div>
        </div>
    </footer>
</template>
