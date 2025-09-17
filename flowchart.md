```mermaid
flowchart TD
    A([Start]) --> B[Login Admin]
    B --> C[Dashboard]

    C --> D[Kelola Kategori]
    C --> E[Upload Foto]
    C --> F[Kelola Foto]

    D --> G[(Database)]
    E --> G[(Database)]
    F --> G[(Database)]

    G --> H[Galeri Publik]
    H --> I([End])
```