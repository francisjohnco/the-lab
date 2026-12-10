// The single source of business facts. Every component reads from SITE.
// These fields come from the client's Business Profile Template.
// Name, address, phone and hours must match the Google Business Profile and Facebook page exactly.
export const SITE = {
  url: 'https://example.com',
  businessName: 'Placeholder Business Name',
  primaryCategory: 'Home Services Contractor', // exact Google Business Profile wording
  // Optional deviation (Williamsburg Kitchen & Bath example): when people search a different phrase than the
  // primary category, put that phrase here as the homepage H1 and name the category hub that carries the
  // primary category keyword instead. Leave both empty to use the standard rule (homepage H1 = primaryCategory).
  homeH1: '',
  primaryHub: '', // category id, e.g. 'kitchen-remodeling'
  positioning: 'One-sentence positioning statement placeholder.',
  phone: '(555) 555-0100',
  email: 'hello@example.com',
  address: { street: '123 Placeholder St', city: 'City', state: 'ST', zip: '00000' },
  geo: { latitude: 0, longitude: 0 },
  serviceAreaLine: 'Serving [Area] to [Area]',
  serviceArea: ['Town One', 'Town Two', 'Town Three', 'Town Four', 'Town Five', 'Town Six', 'Town Seven', 'Town Eight', 'Town Nine', 'Town Ten'],
  hours: [
    { days: 'Monday to Friday', open: '8:00 AM', close: '5:00 PM' },
    { days: 'Saturday', open: '9:00 AM', close: '1:00 PM' },
  ],
  trustBar: { yearsInBusiness: 0, homesServed: 0, reviewCount: 0 },
  sameAs: [] as string[], // Google Business Profile, Facebook, Instagram, LinkedIn, YouTube, Yelp
  mapEmbedUrl: '',
  web3formsKey: 'YOUR_WEB3FORMS_ACCESS_KEY',
  clickyId: '',
  // SAJMedia additions: the TownScore connection
  townscore: {
    client: '', // the client's id in TownScore, for example 605-drain-solutions
    trackerKey: '', // TownScore website tracker key (visits, phone taps, form fills); required on every client site
    url: 'https://mytownscore.com',
  },
};
