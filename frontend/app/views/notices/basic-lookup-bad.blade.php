@notice([
    'type' => 'warning',
    'message' => [
        'title' => '"' . $orgName . '" - Org.nr: ' . $orgNo,
        'text' =>
            '<p>Leverantörskontrollen har identifierat parametrar som behöver granskas närmare.</p>' .
            '<p>Inköpsenheten på SLF kommer göra en fördjupad kontroll och återkoppla resultatet av granskningen till dig inom 3 arbetsdagar.</p>',
        'size' => 'sm'
    ],
    'icon' => [
        'icon' => 'report',
        'size' => 'md',
        'color' => 'white'
    ],
    'classList' => ['u-margin__top--2']
])
@endnotice
