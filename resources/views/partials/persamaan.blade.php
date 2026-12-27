@php $ket ??= 'text-espresso-700'; $tampil ??= ['benefit', 'cost', 'pembanding', 'skor']; @endphp
@if (in_array('benefit', $tampil))
<figure>
    <figcaption class="text-sm {{ $ket }}">Kriteria benefit (makin besar makin baik)</figcaption>
    <math display="block" class="persamaan" aria-label="r sub i j sama dengan x sub i j dibagi nilai maksimum x sub i j">
        <mrow>
            <msub><mi>r</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub><mo>=</mo>
            <mfrac>
                <msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub>
                <mrow><munder><mi>maks</mi><mi>i</mi></munder><mo>&#x2061;</mo><msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></mrow>
            </mfrac>
        </mrow>
    </math>
</figure>
@endif
@if (in_array('cost', $tampil))
<figure>
    <figcaption class="text-sm {{ $ket }}">Kriteria cost (makin kecil makin baik)</figcaption>
    <math display="block" class="persamaan" aria-label="r sub i j sama dengan nilai minimum x sub i j dibagi x sub i j">
        <mrow>
            <msub><mi>r</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub><mo>=</mo>
            <mfrac>
                <mrow><munder><mi>min</mi><mi>i</mi></munder><mo>&#x2061;</mo><msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></mrow>
                <msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub>
            </mfrac>
        </mrow>
    </math>
</figure>
@endif
@if (in_array('pembanding', $tampil))
<figure>
    <figcaption class="text-sm {{ $ket }}">Nilai pembanding pada kriteria ke-j</figcaption>
    <math display="block" class="persamaan" aria-label="Maksimum x sub i j sama dengan maksimum dari x sub 1 j sampai x sub m j. Minimum x sub i j sama dengan minimum dari x sub 1 j sampai x sub m j">
        <mtable columnalign="right left" rowspacing="0.5em">
            <mtr>
                <mtd><munder><mi>maks</mi><mi>i</mi></munder><mo>&#x2061;</mo><msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></mtd>
                <mtd><mo>=</mo><mi>maks</mi><mo>&#x2061;</mo><mo>{</mo><msub><mi>x</mi><mrow><mn>1</mn><mi>j</mi></mrow></msub><mo>,</mo><msub><mi>x</mi><mrow><mn>2</mn><mi>j</mi></mrow></msub><mo>,</mo><mo>&#x2026;</mo><mo>,</mo><msub><mi>x</mi><mrow><mi>m</mi><mi>j</mi></mrow></msub><mo>}</mo></mtd>
            </mtr>
            <mtr>
                <mtd><munder><mi>min</mi><mi>i</mi></munder><mo>&#x2061;</mo><msub><mi>x</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub></mtd>
                <mtd><mo>=</mo><mi>min</mi><mo>&#x2061;</mo><mo>{</mo><msub><mi>x</mi><mrow><mn>1</mn><mi>j</mi></mrow></msub><mo>,</mo><msub><mi>x</mi><mrow><mn>2</mn><mi>j</mi></mrow></msub><mo>,</mo><mo>&#x2026;</mo><mo>,</mo><msub><mi>x</mi><mrow><mi>m</mi><mi>j</mi></mrow></msub><mo>}</mo></mtd>
            </mtr>
        </mtable>
    </math>
</figure>
@endif
@if (in_array('terbobot', $tampil))
<figure>
    <figcaption class="text-sm {{ $ket }}">Nilai ternormalisasi terbobot</figcaption>
    <math display="block" class="persamaan" aria-label="y sub i j sama dengan w sub j dikali r sub i j">
        <mrow>
            <msub><mi>y</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub><mo>=</mo>
            <msub><mi>w</mi><mi>j</mi></msub><mo>&#x22C5;</mo><msub><mi>r</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub>
        </mrow>
    </math>
</figure>
@endif
@if (in_array('skor', $tampil))
<figure>
    <figcaption class="text-sm {{ $ket }}">Skor akhir menu ke-i</figcaption>
    <math display="block" class="persamaan" aria-label="V sub i sama dengan jumlah dari j sama dengan 1 sampai n, w sub j dikali r sub i j">
        <mrow>
            <msub><mi>V</mi><mi>i</mi></msub><mo>=</mo>
            <munderover><mo>&#x2211;</mo><mrow><mi>j</mi><mo>=</mo><mn>1</mn></mrow><mi>n</mi></munderover>
            <msub><mi>w</mi><mi>j</mi></msub><mo>&#x22C5;</mo><msub><mi>r</mi><mrow><mi>i</mi><mi>j</mi></mrow></msub>
        </mrow>
    </math>
</figure>
@endif
