<!DOCTYPE html>
<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>PLATAFORMA VIRTUAL - MUSERPOL {{ $title ?? '' }}</title>
    <link rel="stylesheet" href="{{ public_path('css/materialicons.css') }}" media="all" />

    <link rel="stylesheet" href="{{ public_path('css/wkhtml.css') }}" media="all" />

</head>

<body>
    <div class="page-break">
        <table class="w-100 ">
            <tr>
                <th class="w-20 text-left no-padding no-margins align-middle">
                    <div class="text-center">
                        <img src="{{ public_path('images/logo.jpg') }}" class="w-100">
                    </div>
                </th>
                <th class="w-50 align-top">
                    <span class="font-semibold uppercase leading-tight text-md">
                    {{ $institution ?? 'MUTUAL DE SERVICIOS AL POLICÍA "MUSERPOL"' }} <br>
                    {{ $direction ?? 'DIRECCIÓN DE BENEFICIOS ECONÓMICOS' }} <br>
                    @if(isset($unit1))
                        {!! $unit1 !!}
                    @endif
                    {{ $unit ?? 'UNIDAD DE OTORGACIÓN DE FONDO DE RETIRO POLICIAL SOLIDARIO, CUOTA MORTUORIA Y AUXILIO MORTUORIO' }}
                </span>
                </th>
                <th class="w-20 no-padding no-margins align-top">
                </th>
            </tr>
            <tr>
                <td colspan="3" style="border-bottom: 1px solid #22292f;"></td>
            </tr>
            <tr>
                <td colspan="3" class="font-bold text-center text-xl uppercase">
                    {{ $title }} @if (isset($subtitle))
                    <br><span class="font-medium text-lg">{!! $subtitle ?? '' !!}</span> @endif
                </td>
            </tr>

        </table>

        <div class="block">

            @yield('content')
            <table class="table-info w-100 m-b-5 text-sm">
                <thead class="bg-grey-darker">
                    <tr class="font-medium text-white text-sm text-center">
                        <td>Nº</td>
                        <td>GESTION</td>
                        <td>FECHA DE SOL.</td>
                        <td>Nº SOL.</td>
                        <td>FECHA DE RES.</td>
                        <td>RESOL. COMISION Nº</td>
                        <td>GRADO</td>
                        <td>Nº C.I.</td>
                        <td>TITULAR</td>
                        <td>CONCEPTO</td>
                        <td>CIUDAD</td>
                    <tr></tr>
                </thead>
                <tbody>
                    @php
                        $index = 1
                    @endphp
                    @foreach ($procedures as $procedure)
                        <tr>
                            <td class="uppercase px-5 text-right">{{ $index++ }}</td>
                            <td class="uppercase px-5 text-right">{{ $year }}</td>
                            <td class="uppercase px-5 text-right">{{ $procedure->reception_date }}</td>
                            <td class="uppercase px-5 text-right">{{ $procedure->code }}</td>
                            @php ($correlative = $procedure->getCorrelative(40))
                            @if ($correlative)
                                <td class="uppercase px-5 text-right">{{ $correlative->date }}</td>
                                <td class="uppercase px-5 text-right">{{ $correlative->code }}</td>
                            @else
                                @for ($i=0; $i<2; $i++)
                                    <td class="uppercase px-5 text-center">-</td>
                                @endfor
                            @endif
                            <td class="uppercase px-15 text-left">{{ $procedure->affiliate->degree->shortened }}</td>
                            <td class="uppercase px-15 text-left">{{ $procedure->affiliate->ciWithExt() }}</td>
                            <td class="uppercase px-15 text-left">{{ $procedure->affiliate->fullName() }}</td>
                            <td class="uppercase px-15 text-left">{{ $procedure->procedure_modality->name }}</td>
                            <td class="uppercase px-15 text-left">{{ $procedure->city_end->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <footer>
            @yield('footer')
        </footer>
    </div>
</body>

</html>