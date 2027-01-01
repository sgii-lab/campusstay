# User Journeys

**Status: proposed, awaiting review.** The workflow documents named in the brief will be written with their milestones and will expand on these.

## 1. Student finds and books a room

```mermaid
flowchart TD
    A[Choose institution and campus] --> B[See listings on list or map]
    B --> C[Filter by budget, room type, date]
    C --> D[Open listing: itemised costs, trust labels, free spaces]
    D --> E{Signed in, email verified?}
    E -->|No| F[Register, then return to this listing]
    F --> G
    E -->|Yes| G[Save, ask a question or apply]
    G --> H[Provider reviews application]
    H -->|More information| G
    H -->|Rejected| I[Reason shown, similar listings]
    H -->|Approved| J[Student requests booking]
    J --> K{Bed still free?}
    K -->|No| I
    K -->|Yes| L[Bed held with a visible deadline]
    L -->|Provider confirms| M[Confirmed: exact address released]
    L -->|Deadline passes| N[Hold released, both notified]
```

Edge cases:
- Browsing never needs an account.
- A student may hold several approvals, but confirming one withdraws overlapping bookings only after the student agrees.
- If a listing is suspended, open applications pause and the student is told.

## 2. Landlord lists a property

```mermaid
flowchart TD
    A[Register as provider] --> B[Organisation created automatically]
    B --> C[Add property: location, photos, amenities]
    C --> D[Add rooms and beds]
    D --> E[Create listing with itemised charges]
    E --> F[Submit for review]
    F --> G{Moderator decision}
    G -->|Rejected| H[Reason shown] --> E
    G -->|Approved| I[Published as independently listed]
    B --> V[Submit verification documents]
    V --> W{Officer decision}
    W -->|More information| V
    W -->|Verified| X[Verified label until the expiry date]
```

Edge cases:
- A single-room landlord sees one short form; buildings and floors are filled in for them.
- Changing price, location, photos or description sends a published listing back for review. Pausing or marking it unavailable does not.
- Beds with confirmed bookings cannot be deleted.

## 3. Institution joins

```mermaid
flowchart TD
    A[Directory entry created by Campus Stay] --> B[Public page: not a partner]
    B --> C[Institution applies for partnership]
    C --> D[Campus Stay checks the applicant's authority]
    D -->|Declined| B
    D -->|Agreed| E[Partnership recorded with dates and documents]
    E --> F[First administrator invited]
    F --> G[Invites staff, completes campuses]
    G --> H[Adds official residences]
    G --> I[Endorses properties]
    G --> J[Publishes announcements]
    G --> K[Reports a provider]
```

Edge cases:
- When a partnership ends, its labels disappear and endorsements stop showing. History is kept.
- Reporting a provider opens an investigation. It does not suspend them automatically.

## 4. Verification officer reviews a provider

1. Takes the oldest case in the queue. Their own organisations are excluded.
2. Opens the documents; each view is logged.
3. Completes the checklist.
4. Verifies with an expiry date, rejects with a reason, or asks for more information.
5. The provider is notified, then reminded before expiry.

## 5. A suspicious listing is reported

1. Anyone can report a listing. Signed-out reports are rate limited.
2. Related reports are grouped into one investigation.
3. The moderator can suspend the listing, which removes it from search at once.
4. Students with open applications or bookings are warned.
5. The provider sees the reason and can appeal through support.
